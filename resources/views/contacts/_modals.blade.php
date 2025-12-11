<div id="createModal" style="display:none;" class="bg-white p-4 rounded shadow">
  <form id="createContactForm" enctype="multipart/form-data">
    @csrf
    <input name="name" placeholder="Name" class="p-2 border w-full mb-2" required />
    <input name="email" placeholder="Email" class="p-2 border w-full mb-2" />
    <input name="phone" placeholder="Phone" class="p-2 border w-full mb-2" />
    <div class="mb-2"><label><input type="radio" name="gender" value="male"> Male</label> <label><input type="radio" name="gender" value="female"> Female</label></div>
    <input type="file" name="profile_image" class="mb-2" />
    <input type="file" name="additional_file" class="mb-2" />
    <div id="customFieldsContainer"></div>
    <button type="submit" class="p-2 bg-black text-white">Save</button>
  </form>
</div>

<div id="mergeModal" style="display:none;" class="bg-white p-4 rounded shadow">
  <select id="mergeMaster"><option value="">Select master</option></select>
  <select id="mergeSecondary"><option value="">Select secondary</option></select>
  <div>
    <label><input type="radio" name="merge_policy" value="master" checked> Keep Master</label>
    <label><input type="radio" name="merge_policy" value="secondary"> Use Secondary</label>
    <label><input type="radio" name="merge_policy" value="append"> Append Both</label>
  </div>
  <button id="confirmMergeBtn" class="p-2 bg-black text-white">Confirm Merge</button>
</div>
