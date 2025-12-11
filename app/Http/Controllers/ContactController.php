<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\ContactEmail;
use App\Models\ContactPhone;
use App\Models\ContactCustomValue;
use App\Models\CustomField;
use App\Models\ContactMergeHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        if ($request->wantsJson() || $request->ajax()) {
            $query = Contact::query();
            if ($request->filled('q_name')) $query->where('name','like','%'.$request->q_name.'%');
            if ($request->filled('q_email')) $query->where('email','like','%'.$request->q_email.'%');
            if ($request->filled('q_gender')) $query->where('gender',$request->q_gender);

            $contacts = $query->with(['emails','phones','mergedInto'])->paginate(15);
            return response()->json($contacts);
        }

        return view('contacts.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'nullable|email',
            'phone'=>'nullable|string|max:50',
            'gender'=>'nullable|in:male,female,other',
            'profile_image'=>'nullable|file|mimes:jpg,png|max:2048',
            'additional_file'=>'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        DB::transaction(function() use($request, &$contact) {
            $data = $request->only(['name','email','phone','gender']);
            if ($request->hasFile('profile_image')) $data['profile_image'] = $request->file('profile_image')->store('profiles','public');
            if ($request->hasFile('additional_file')) $data['additional_file'] = $request->file('additional_file')->store('files','public');

            $contact = Contact::create($data);

            foreach($request->input('emails',[]) as $e) ContactEmail::create(['contact_id'=>$contact->id,'email'=>$e]);
            foreach($request->input('phones',[]) as $p) ContactPhone::create(['contact_id'=>$contact->id,'phone'=>$p]);

            foreach($request->input('custom',[]) as $key => $val){
                $field = CustomField::where('key',$key)->first();
                if($field) ContactCustomValue::create(['contact_id'=>$contact->id,'custom_field_id'=>$field->id,'value'=>is_array($val)?json_encode($val):$val]);
            }
        });

        return response()->json(['success'=>true]);
    }

    public function update(Request $request, Contact $contact)
    {
        $request->validate(['name'=>'required|string|max:255']);

        DB::transaction(function() use($request, $contact){
            $data = $request->only(['name','email','phone','gender']);
            if ($request->hasFile('profile_image')) $data['profile_image'] = $request->file('profile_image')->store('profiles','public');
            if ($request->hasFile('additional_file')) $data['additional_file'] = $request->file('additional_file')->store('files','public');
            $contact->update($data);

            if ($request->has('emails')){
                $contact->emails()->delete();
                foreach($request->input('emails',[]) as $e) ContactEmail::create(['contact_id'=>$contact->id,'email'=>$e]);
            }
            if ($request->has('phones')){
                $contact->phones()->delete();
                foreach($request->input('phones',[]) as $p) ContactPhone::create(['contact_id'=>$contact->id,'phone'=>$p]);
            }

            if ($request->has('custom')){
                foreach($request->input('custom',[]) as $key => $val){
                    $field = CustomField::where('key',$key)->first();
                    if(!$field) continue;
                    $cv = ContactCustomValue::firstOrNew(['contact_id'=>$contact->id,'custom_field_id'=>$field->id]);
                    $cv->value = is_array($val)?json_encode($val):$val;
                    $cv->save();
                }
            }
        });

        return response()->json(['success'=>true]);
    }

    public function destroy(Contact $contact)
    {
        // mark as merged/inactive instead of deleting
        $contact->update(['is_merged' => true]);
        return response()->json(['success'=>true]);
    }

    public function merge(Request $request)
    {
        $request->validate([
            'master'=>'required|exists:contacts,id',
            'secondary'=>'required|exists:contacts,id',
            'policy'=>'required|in:master,secondary,append'
        ]);

        $master = Contact::with(['emails','phones','customValues'])->findOrFail($request->master);
        $secondary = Contact::with(['emails','phones','customValues'])->findOrFail($request->secondary);

        if ($master->id == $secondary->id) return response()->json(['error'=>'Choose two different contacts'],422);

        DB::transaction(function() use($master,$secondary,$request,&$payload){
            $payload = ['emails'=>[],'phones'=>[],'custom'=>[],'files'=>[]];

            // emails
            foreach($secondary->emails as $e){
                if(!$master->emails->contains('email',$e->email)){
                    ContactEmail::create(['contact_id'=>$master->id,'email'=>$e->email]);
                    $payload['emails'][] = $e->email;
                }
            }
            // phones
            foreach($secondary->phones as $p){
                if(!$master->phones->contains('phone',$p->phone)){
                    ContactPhone::create(['contact_id'=>$master->id,'phone'=>$p->phone]);
                    $payload['phones'][] = $p->phone;
                }
            }

            // custom values
            foreach($secondary->customValues as $cv){
                $existing = $master->customValues->firstWhere('custom_field_id',$cv->custom_field_id);
                if(!$existing){
                    ContactCustomValue::create(['contact_id'=>$master->id,'custom_field_id'=>$cv->custom_field_id,'value'=>$cv->value]);
                    $payload['custom'][] = ['field'=>$cv->custom_field_id,'value'=>$cv->value,'action'=>'copied'];
                } else if($existing->value != $cv->value){
                    if($request->policy == 'secondary'){
                        $old = $existing->value;
                        $existing->update(['value'=>$cv->value]);
                        $payload['custom'][] = ['field'=>$cv->custom_field_id,'old'=>$old,'new'=>$cv->value,'action'=>'overwritten'];
                    } elseif($request->policy == 'append'){
                        $vals = array_unique(array_filter(array_merge(
                            (array)json_decode($existing->value,true) ?? [$existing->value],
                            (array)json_decode($cv->value,true) ?? [$cv->value]
                        )));
                        $existing->update(['value'=>json_encode($vals)]);
                        $payload['custom'][] = ['field'=>$cv->custom_field_id,'new'=>$vals,'action'=>'appended'];
                    } else {
                        $payload['custom'][] = ['field'=>$cv->custom_field_id,'master_kept'=>$existing->value,'other'=>$cv->value,'action'=>'kept_master'];
                    }
                }
            }

            // files
            if($secondary->profile_image && !$master->profile_image){
                $from = storage_path('app/public/'.$secondary->profile_image);
                if(file_exists($from)){
                    $dest = 'merged/'.basename($secondary->profile_image);
                    Storage::disk('public')->copy($secondary->profile_image,$dest);
                    $master->update(['profile_image'=>$dest]);
                    $payload['files'][] = ['profile_image'=>$dest,'action'=>'moved_to_master'];
                }
            } elseif($secondary->profile_image && $master->profile_image){
                $dest = 'merged/'.basename($secondary->profile_image);
                Storage::disk('public')->copy($secondary->profile_image,$dest);
                $payload['files'][] = ['profile_image'=>$dest,'action'=>'copied_to_merged_storage'];
            }

            // mark secondary merged
            $secondary->update(['is_merged'=>true,'merged_into_id'=>$master->id]);

            // history
            ContactMergeHistory::create([
                'master_contact_id'=>$master->id,
                'merged_contact_id'=>$secondary->id,
                'merged_payload'=>json_encode($payload),
                'performed_by'=>auth()->id() ?? null,
            ]);
        });

        return response()->json(['success'=>true,'payload'=>$payload]);
    }
}
