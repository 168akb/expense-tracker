@extends('layouts.header')

@section('title', 'Record')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-primary">Transaction Record</h4>
    <div>
        <select id="filter" class="form-control">
            <option value="all">All</option>
            <option value="daily">Today</option>
            <option value="monthly">This Month</option>
            <option value="yearly">This Year</option>
        </select>
    </div>
    <button class="btn btn-success" id="btnAdd"><i class="fas fa-plus"></i> Add Record</button>
</div>

<div id="record-list">
    @foreach ($records as $date => $items)
        <h5 class="mt-4">{{ $date }}</h5>
        @foreach ($items as $record)
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('storage/'.$record->category->image) }}" width="40" class="mr-2">
                    <div>
                        <strong>{{ $record->category->name }}</strong><br>
                        <small class="text-muted">{{ ($record->type) }}</small>
                    </div>
                </div>
                 <div class="text-right">
			        <div class="{{ $record->type == 'expense' ? 'text-danger' : 'text-success' }}">
			            {{ $record->type == 'expense' ? '-' : '+' }} Rp{{ number_format($record->amount, 0, ',', '.') }}
			        </div>
			        <button class="btn btn-sm btn-outline-primary mt-1 view-btn" data-id="{{ $record->id }}">
			            Detail / Edit
			        </button>
                    <button id="delBtn" class="btn btn-sm btn-outline-primary mt-1" data-id="{{ $record->id }}">
                        Delete
                    </button>
			    </div>
            </div>
        @endforeach
    @endforeach
</div>

<!-- Modal Add Record -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="addForm">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Add Record</h5>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
        	<div class="form-group">
	            <label>Type</label>
	            <select name="type" class="form-control" id="type_select">
	              <option value="Income">Income</option>
	              <option value="Expense">Expense</option>
	            </select>
	          </div>
          <div class="form-group">
            <label>Category</label>
            <select name="category_id" class="form-control" id="categorySelect" required>
              @foreach ($categories as $category)
              <option value="{{ $category->id }}" data-type="{{ $category->type }}">{{ $category->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea name="note" class="form-control"></textarea>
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

<!-- Modal Detail/Edit -->
<div class="modal fade" id="recordModal" tabindex="-1" role="dialog" aria-labelledby="recordModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="recordModalLabel">Record Detail</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>

      <form id="recordForm">
        @csrf
        <input type="hidden" id="record_id">
        <div class="modal-body">
        	<div class="form-group">
                <label>Type</label>
                <select name="type" class="form-control" id="type_edit">
                  <option value="Income">Income</option>
                  <option value="Expense">Expense</option>
                </select>
              </div>
          <div class="form-group">
            <label>Category</label>
            <select class="form-control" id="record_category" name="category_id" disabled>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" data-type="{{ $cat->type }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Amount</label>
            <input type="number" class="form-control" id="record_amount" name="amount" disabled>
          </div>
          <div class="form-group">
            <label>Date</label>
            <input type="date" class="form-control" id="record_date" name="date">
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea class="form-control" id="record_description" name="note" disabled></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" id="toggleEditBtn" class="btn btn-secondary">Edit</button>
          <button type="submit" id="saveBtn" class="btn btn-primary d-none">Save</button>
        </div>
      </form>

    </div>
  </div>
</div>



@push('scripts')
<script>
$(function() {

// filter category per type
    $('#type_select').on('change', function () {
        let selectedType = $(this).val();
        let firstMatch = null;

        $('#categorySelect option').each(function () {
            let match = $(this).data('type') === selectedType;
            $(this).toggle(match);

            if (match && !firstMatch) {
                firstMatch = $(this).val();
            }
        });

        // otomatis pilih kategori pertama yang cocok
        $('#categorySelect').val(firstMatch);
    });

// ADD RECORD
    $('#btnAdd').on('click', function() {
        $('#addForm')[0].reset();
         $('#type_select').trigger('change'); 
        $('#addModal').modal('show');
    });

    $('#addForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route("record.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(res) {
                if(res.success){
                    $('#addModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Add Success!',
                        text: 'Record added successfully.',
                        timer: 1000,
                        showConfirmButton: false
                    });
                    location.reload();
                }
            }
        });
    });
// FILTER RECORD
    $('#filter').on('change', function() {
        let period = $(this).val();
        $.get('{{ route("record.filter") }}', { period }, function(data) {
            let html = '';
            $.each(data, function(date, items) {
                html += `<h5 class="mt-4">${date}</h5>`;
                items.forEach(item => {
                    html += `
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div class="d-flex align-items-center">
                            <img src="/storage/${item.category.image}" width="40" class="mr-2">
                            <div>
                                <strong>${item.category.name}</strong><br>
                                <small class="text-muted">${item.type}</small>
                            </div>
                        </div>
                        <span class="${item.type == 'income' ? 'text-success' : 'text-danger'}">
                            ${item.type == 'income' ? '+' : '-'} Rp${parseInt(item.amount).toLocaleString('id-ID')}
                        </span>
                    </div>`;
                });
            });
            $('#record-list').html(html);
        });
    });

});

$(function() {
    // buka modal detail
    $(document).on('click', '.view-btn', function() {
        let id = $(this).data('id');

        $.get('/record/' + id + '/show', function(data) {
            $('#record_id').val(data.id);
            $('#record_date').val(data.date);
            $('#record_category').val(data.category_id);
            $('#type_edit').val(data.type);
            $('#record_amount').val(data.amount);
            $('#record_description').val(data.note);
                        
            // pastikan input dalam mode readonly dulu
            $('#recordForm input, #recordForm select, #recordForm textarea').attr('disabled', true);
            $('#saveBtn').addClass('d-none');
            $('#toggleEditBtn').text('Toggle Edit').removeClass('btn-success').addClass('btn-secondary');
            
            $('#recordModal').modal('show');
        });
    });

    // toggle edit mode
    $('#toggleEditBtn').on('click', function() {
        let edit = $(this).text() === 'Save';

        if ($(this).text() === 'Toggle Edit') {
            // masuk edit mode
            $('#recordForm input, #recordForm select, #recordForm textarea').removeAttr('disabled');
            $('#saveBtn').removeClass('d-none');
            $(this).text('Cancel').removeClass('btn-secondary').addClass('btn-danger');
        } else {
            // keluar edit mode
            $('#recordForm input, #recordForm select, #recordForm textarea').attr('disabled', true);
            $('#saveBtn').addClass('d-none');
            $(this).text('Toggle Edit').removeClass('btn-danger').addClass('btn-secondary');
        }
    });


    // simpan perubahan
    $('#recordForm').on('submit', function(e) {
        e.preventDefault();
        let id = $('#record_id').val();
        let formData = new FormData(this);

        $.ajax({
            url: '/record/' + id + '/update',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    $('#recordModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Update Success!',
                        text: 'Record Updated successfully.',
                        timer: 1000,
                        showConfirmButton: false
                    });
                    location.reload(); // atau reload datatable
                }
            },
            error: function(err) {
                alert('Update failed!');    
            }
        });
    });

    // DELETE
    $('#delBtn').on('click', function() {
        let id = $(this).data('id');

        Swal.fire({
          title: 'Delete Data?',
          showDenyButton: true,
          confirmButtonText: 'Yes',
          denyButtonText: 'No',

        }).then((result) => {
          if (result.isConfirmed) {
             $.ajax({
                url: '/record/' + id,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                }
            });
            Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: 'Record deleted successfully.',
                        timer: 1500,
                        showConfirmButton: false
                    });
            location.reload();
          }
        })
    });
});

</script>
@endpush

@endsection
