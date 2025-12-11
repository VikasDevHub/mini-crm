import $ from 'jquery';
window.$ = window.jQuery = $;

$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } });

function toast(msg){
  const el = document.createElement('div');
  el.textContent = msg;
  el.className = 'fixed bottom-4 right-4 bg-black text-white p-3 rounded';
  document.body.appendChild(el);
  setTimeout(()=>el.remove(),2500);
}

function renderContacts(data){
  let html = '<table class="w-full text-left"><thead><tr><th class="p-2">Name</th><th class="p-2">Email</th><th class="p-2">Phone</th><th class="p-2">Gender</th><th class="p-2">Actions</th></tr></thead><tbody>';
  data.forEach(c => {
    html += `<tr class="border-t"><td class="p-2">${c.name}${c.is_merged?'<div class="text-xs text-red-600">Merged into #'+(c.merged_into?.id||'')+'</div>':''}</td><td class="p-2">${c.email||''}</td><td class="p-2">${c.phone||''}</td><td class="p-2">${c.gender||''}</td><td class="p-2"><button class="editBtn" data-id="${c.id}">Edit</button> <button class="deleteBtn" data-id="${c.id}">Delete</button> <button class="mergeBtn" data-id="${c.id}">Merge</button></td></tr>`;
  });
  html += '</tbody></table>';
  document.getElementById('contactsTable').innerHTML = html;
}

export function loadContacts(params = {}){
  $.get('/contacts', params, function(res){
    const data = res.data || res;
    renderContacts(data);
  }, 'json');
}

$(function(){
  loadContacts();

  $('#searchBtn').on('click', function(){ loadContacts({ q_name: $('#q_name').val(), q_email: $('#q_email').val(), q_gender: $('#q_gender').val() }); });

  $(document).on('click', '.deleteBtn', function(){
    if(!confirm('Delete this contact?')) return;
    const id = $(this).data('id');
    $.ajax({ url: `/contacts/${id}`, method: 'DELETE', success(){ toast('Deleted'); loadContacts(); } });
  });

  $('#createBtn').on('click', function(){ $('#createModal').show(); });

  $('#createContactForm').on('submit', function(e){
    e.preventDefault();
    const fd = new FormData(this);
    $.ajax({ url: '/contacts', method: 'POST', data: fd, processData:false, contentType:false, success(){ toast('Created'); $('#createModal').hide(); loadContacts(); }, error(xhr){ alert('Error: '+(xhr.responseJSON?.message||xhr.statusText)); } });
  });

  $('#confirmMergeBtn').on('click', function(){
    alert("Merge clicked!")
    const master = $('#mergeMaster').val();
    const secondary = $('#mergeSecondary').val();
    const policy = $('input[name=merge_policy]:checked').val();
    $.post('/contacts/merge', { master, secondary, policy }, function(res){ toast('Merged'); $('#mergeModal').hide(); loadContacts(); }, 'json').fail(function(xhr){ alert(xhr.responseJSON?.message || 'Error'); });
  });
});
