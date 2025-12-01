@extends('layouts.header')

@section('title', 'Category')

@section('content')

<div class="mb-3 text-right">
    <button class="btn btn-success" id="btnAdd">
        <i class="fas fa-plus"></i> Add Category
    </button>
</div>

<!-- Content Row -->
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Categories</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Image</th>
                                            <th>Type</th>
                                            <th>Name</th>
                                            <th>Created at</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

<!-- Modal Add -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addModalLabel">Add New Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="addForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
            <div class="form-group">
            <label>Type</label>
                <select name="type" class="form-control" id="add_name">
                    <option value="Income">Income</option>
                    <option value="Expense">Expense</option>
                </select>
            </div>
          <div class="form-group">
            <label for="add_name">Category Name</label>
            <input type="text" class="form-control" id="add_name" name="name" required>
          </div>

          <div class="form-group">
            <label for="add_image">Upload Image</label>
            <input type="file" class="form-control-file" id="add_image" name="image" required>
          </div>
          <div class="form-group text-center">
                <img id="add_preview" src="" width="100" class="d-none mt-2 border rounded">
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel">Edit Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="editForm" enctype="multipart/form-data">
        @csrf
        <div class="modal-body">
          <input type="hidden" id="edit_id">
          <div class="form-group">
            <label for="edit_type">Type</label>
                <select name="type" class="form-control" id="edit_type">
                    <option value="Income">Income</option>
                    <option value="Expense">Expense</option>
                </select>
            </div>
          <div class="form-group">
            <label for="edit_name">Category Name</label>
            <input type="text" class="form-control" id="edit_name" name="name" required>
          </div>

          <div class="form-group">
            <label for="edit_image">Upload New Image (optional)</label>
            <input type="file" class="form-control-file" id="edit_image" name="image">
          </div>

          <div class="form-group">
            <img id="preview_image" src="" width="100" class="mt-2 border rounded">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>


@push('scripts')

<script>
$(function() {
    let table = $('#dataTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('category.data') }}",
        columns: [
            { data: 'id', name: 'id' },
            { data: 'image', name: 'image', orderable: false, searchable: false },
            { data: 'type', name: 'type' },
            { data: 'name', name: 'name' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });

    // PREVIEW ADD IMAGE
    $('#add_image').on('change', function(e) {
        let file = e.target.files[0];
        if (!file) return;

    let url = URL.createObjectURL(file);
        $('#add_preview').attr('src', url).removeClass('d-none');
    });
    // RESET IMAGE MODAL
    $('#addModal').on('hidden.bs.modal', function() {
        $('#add_preview').attr('src', '').addClass('d-none');
        $('#addForm')[0].reset();
    });


    // ADD
    $('#btnAdd').on('click', function() {
        $('#addForm')[0].reset();
        $('#addModal').modal('show');
    });

    $('#addForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: '{{ route("category.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    $('#addModal').modal('hide');
                    $('#dataTable').DataTable().ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'Add Success!',
                        text: 'Category added successfully.',
                        timer: 1000,
                        showConfirmButton: false
                    });
                }
            },
            error: function(err) {
                alert('Failed to add category!');
            }
        });
    });


    // DELETE
    $('#dataTable').on('click', '.delete-btn', function() {
        let id = $(this).data('id');
        if (confirm('Delete this data?')) {
            $.ajax({
                url: '/category/' + id,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    table.ajax.reload();
                     Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: 'Category deleted successfully.',
                        timer: 1000,
                        showConfirmButton: false
                    });
                }
            });
        }
    });

    // EDIT
	$('#dataTable').on('click', '.edit-btn', function() {
	    let id = $(this).data('id');

	    $.get('/category/' + id + '/show', function(data) {
	        $('#edit_id').val(data.id);
            $('#edit_type').val(data.type);
            $('#edit_category').val(data.category);
	        $('#edit_name').val(data.name);
	        $('#preview_image').attr('src', '/storage/' + data.image);
	        $('#editModal').modal('show');
	    });
	});

	// UPDATE
	$('#editForm').on('submit', function(e) {
	    e.preventDefault();
	    let id = $('#edit_id').val();
	    let formData = new FormData(this);

	    $.ajax({
	        url: '/category/' + id + '/update',
	        method: 'POST',
	        data: formData,
	        processData: false,
	        contentType: false,
	        success: function(res) {
	            if (res.success) {
	                $('#editModal').modal('hide');
	                $('#dataTable').DataTable().ajax.reload();
                    Swal.fire({
                        icon: 'success',
                        title: 'Update!',
                        text: 'Category updated successfully.',
                        timer: 1000,
                        showConfirmButton: false
                    });
	            }
	        },
	        error: function(err) {
	            alert('Update failed!');
	        }
	    });
	});

});
</script>
@endpush

@endsection