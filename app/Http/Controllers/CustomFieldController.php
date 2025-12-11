<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\CustomField;

class CustomFieldController extends Controller {
  public function index(){ $fields = CustomField::all(); return view('custom_fields.index', compact('fields')); }
  public function create(){ return view('custom_fields.create'); }
  public function store(Request $r){
    $r->validate(['label'=>'required','key'=>'required|unique:custom_fields,key','type'=>'required']);
    $data = $r->only(['label','key','type']);
    if($r->filled('options')) $data['options'] = json_encode(array_map('trim', explode("\n",$r->options)));
    if($r->filled('validation')) $data['validation'] = $r->validation;
    CustomField::create($data);
    return redirect()->route('custom-fields.index')->with('success','Created');
  }
}
