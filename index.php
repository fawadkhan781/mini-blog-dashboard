<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Blog Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    body { background: #f8f9fa; }
    .card { box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-radius: 12px; transition: 0.3s; }
    .card:hover { transform: translateY(-2px); }
    .post-card { transition: 0.2s; }
    .post-card:hover { transform: scale(1.01); }
    #alerts { position: fixed; top: 20px; right: 20px; z-index: 1050; width: auto; max-width: 300px; }
    .btn { transition: 0.2s; }
    .btn:hover { opacity: 0.85; }
    @media(max-width:767px){ #alerts { width: 90%; } }
  </style>
</head>
<body>
<div class="container py-4">
  <h1 class="mb-4 text-primary"><i class="bi bi-journal-text"></i> Blog Dashboard</h1>

  <div id="alerts"></div>

  <div class="row">
    <div class="col-md-4 mb-3">
      <div class="card p-3 bg-white">
        <h5 class="mb-3 text-success"><i class="bi bi-plus-circle"></i> Create Post</h5>
        <form id="createPost">
          <input type="text" id="title" class="form-control mb-2" placeholder="Title" required>
          <textarea id="body" class="form-control mb-2" placeholder="Body" rows="5" required></textarea>
          <button class="btn btn-success w-100"><i class="bi bi-save"></i> Create Post</button>
        </form>
        <input type="text" id="search" class="form-control mt-3" placeholder="Search by title...">
      </div>
    </div>

    <div class="col-md-8">
      <div class="card p-3 bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="text-primary"><i class="bi bi-list-ul"></i> Posts</h5>
          <select id="sort" class="form-select w-auto">
            <option value="DESC">Newest</option>
            <option value="ASC">Oldest</option>
          </select>
        </div>
        <div id="postsList"></div>
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="deleteModalLabel"><i class="bi bi-exclamation-triangle"></i> Confirm Delete</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">Are you sure you want to delete post: <strong id="deletePostTitle"></strong>?</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmDelete"><i class="bi bi-trash"></i> Delete</button>
      </div>
    </div>
  </div>
</div>

<script>
const API='api.php';
let POSTS=[];
let deleteId=null;
let deleteTitle='';

function alertMsg(type,msg){
  const id='alert'+Date.now();
  const html=`<div id="${id}" class="alert alert-${type} alert-dismissible fade show" role="alert">
    ${msg}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>`;
  $('#alerts').append(html);
  setTimeout(()=>{ $('#'+id).alert('close'); }, 3000);
}

function loadPosts(){
  $.get(API+'?action=list',function(res){
    POSTS=res;
    renderPosts();
  });
}

function renderPosts(){
  const q=$('#search').val().toLowerCase();
  let html='';
  POSTS.filter(p=>p.title.toLowerCase().includes(q)).forEach(p=>{
    html+=`<div class="post-card border rounded p-3 mb-2 d-flex justify-content-between align-items-start shadow-sm bg-light">
      <div>
        <h6 class="fw-bold">${p.title}</h6>
        <small class="text-muted">${p.created_at}</small>
        <p>${p.body.length>150?p.body.substring(0,150)+'...':p.body}</p>
      </div>
      <button class="btn btn-outline-danger btn-sm deleteBtn" data-id="${p.id}" data-title="${p.title}" title="Delete"><i class="bi bi-trash"></i></button>
    </div>`;
  });
  if(!html) html='<p class="text-muted">No posts found.</p>';
  $('#postsList').html(html);
}

$(function(){
  loadPosts();

  $('#sort').on('change',function(){
    POSTS.sort((a,b)=>($(this).val()==='ASC')?new Date(a.created_at)-new Date(b.created_at):new Date(b.created_at)-new Date(a.created_at));
    renderPosts();
  });

  $('#search').on('input',renderPosts);

  $('#createPost').submit(function(e){
    e.preventDefault();
    const title=$('#title').val(), body=$('#body').val();
    if(!title || !body){ alertMsg('warning','Title and Body required'); return; }

    $.ajax({
      url: API+'?action=create',
      method:'POST',
      contentType:'application/json',
      data:JSON.stringify({title,body}),
      success:function(){ 
        alertMsg('success','Post created successfully'); 
        $('#title,#body').val(''); 
        loadPosts(); 
      },
      error:function(){ alertMsg('danger','Failed to create post'); }
    });
  });

  $(document).on('click','.deleteBtn',function(){
    deleteId=$(this).data('id');
    deleteTitle=$(this).data('title');
    $('#deletePostTitle').text(deleteTitle);
    const modal=new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
  });

  $('#confirmDelete').click(function(){
    if(!deleteId) return;
    $.get(API+'?action=delete&id='+deleteId,function(){
      alertMsg('success','Post deleted successfully');
      loadPosts();
      deleteId=null;
      deleteTitle='';
      const modalEl=document.getElementById('deleteModal');
      const modal=bootstrap.Modal.getInstance(modalEl);
      modal.hide();
    });
  });
});
</script>
</body>
</html>
