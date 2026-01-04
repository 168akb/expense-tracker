@extends('layouts.header')

@section('title', 'Record')

@section('content')
@php
    $totalIncome = 0;
    $totalExpense = 0;
    foreach ($records as $date => $items) {
        foreach ($items as $record) {
            if (strtolower($record->type) == 'income') {
                $totalIncome += $record->amount;
            } else {
                $totalExpense += $record->amount;
            }
        }
    }
@endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-primary">Transaction Record</h4>
    <button class="btn btn-success" id="btnAdd"><i class="fas fa-plus"></i> Add Record</button>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="form-row align-items-end">
            <div class="form-group col-md-3">
                <label for="filter_type">Filter By</label>
                <select id="filter_type" class="form-control">
                    <option value="all" selected>All</option>
                    <option value="daily">Today</option>
                    <option value="monthly">Monthly</option>
                    <option value="yearly">Yearly</option>
                    <option value="custom">Custom Range</option>
                </select>
            </div>
            <div class="form-group col-md-3" id="monthly_filter" style="display: none;">
                <label for="month_input">Select Month</label>
                <input type="month" id="month_input" class="form-control" value="{{ date('Y-m') }}">
            </div>
            <div class="form-group col-md-2" id="yearly_filter" style="display: none;">
                <label for="year_input">Select Year</label>
                <input type="number" id="year_input" class="form-control" placeholder="Year" value="{{ date('Y') }}">
            </div>
            <div class="form-group col-md-4" id="custom_filter" style="display: none;">
                <label>Select Date Range</label>
                <div class="input-group"><input type="date" id="start_date" class="form-control" value="{{ date('Y-m-d') }}"><span class="input-group-text mx-2"> to </span><input type="date" id="end_date" class="form-control" value="{{ date('Y-m-d') }}"></div>
            </div>
            <div class="form-group col-md-auto"><button id="filterBtn" class="btn btn-primary">Filter</button></div>
        </div>
        
        <div class="row mt-3">
            <div class="col-md-6">
                <div class="alert alert-success mb-0">
                    <h6 class="font-weight-bold mb-0">Total Income: <span id="total_income_display">Rp{{ number_format($totalIncome, 0, ',', '.') }}</span></h6>
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-danger mb-0">
                    <h6 class="font-weight-bold mb-0">Total Expense: <span id="total_expense_display">Rp{{ number_format($totalExpense, 0, ',', '.') }}</span></h6>
                </div>
            </div>
        </div>
    </div>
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
                        <small class="text-muted">{{ ($record->category->type) }}</small>
                    </div>
                </div>
                 <div class="text-right">
			        <div class="{{ $record->type == 'expense' ? 'text-danger' : 'text-success' }}">
			            {{ $record->type == 'expense' ? '-' : '+' }} Rp{{ number_format($record->amount, 0, ',', '.') }}
			        </div>
			        <button class="btn btn-sm btn-outline-primary mt-1 view-btn" data-id="{{ $record->id }}">
			            Detail / Edit
			        </button>
                    <button class="delBtn btn btn-sm btn-outline-danger mt-1" data-id="{{ $record->id }}">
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

    // filter category per type (EDIT MODAL)
    $('#type_edit').on('change', function () {
        let selectedType = $(this).val();
        let firstMatch = null;

        $('#record_category option').each(function () {
            let match = $(this).data('type') === selectedType;
            $(this).toggle(match);

            if (match && !firstMatch) {
                firstMatch = $(this).val();
            }
        });

        $('#record_category').val(firstMatch);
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

    // Show/hide filter inputs based on selection
    $('#filter_type').on('change', function() {
        const filterType = $(this).val();
        $('#monthly_filter').hide();
        $('#yearly_filter').hide();
        $('#custom_filter').hide();

        if (filterType === 'monthly') {
            $('#monthly_filter').show();
        } else if (filterType === 'yearly') {
            $('#yearly_filter').show();
        } else if (filterType === 'custom') {
            $('#custom_filter').show();
        }
    }).trigger('change');

    // Handle filter button click
    $('#filterBtn').on('click', function() {
        let filterType = $('#filter_type').val();
        let params = {
            period: filterType,
            _token: '{{ csrf_token() }}'
        };

        if (filterType === 'monthly') {
            params.month = $('#month_input').val();
            if (!params.month) {
                return alert('Please select a month.');
            }
        } else if (filterType === 'yearly') {
            params.year = $('#year_input').val();
            if (!params.year) {
                return alert('Please enter a year.');
            }
        } else if (filterType === 'custom') {
            params.start_date = $('#start_date').val();
            params.end_date = $('#end_date').val();
            if (!params.start_date || !params.end_date) {
                return alert('Please select a start and end date.');
            }
        }

        $.get('{{ route("record.filter") }}', params, function(data) {
            renderRecords(data);
        });
    });

    //update tampilan total expense & income ketika mem-filter data
    function renderRecords(data) {
        let html = '';
        let totalIncome = 0;
        let totalExpense = 0;

        if ($.isEmptyObject(data)) {
            html = '<div class="text-center mt-4 p-4 border rounded">No records found for the selected period.</div>';
        } else {
            $.each(data, function(date, items) {
                html += `<h5 class="mt-4">${date}</h5>`;
                items.forEach(item => {
                    if (item.type.toLowerCase() === 'income') {
                        totalIncome += parseInt(item.amount);
                    } else {
                        totalExpense += parseInt(item.amount);
                    }

                    let amount_class = item.type == 'expense' ? 'text-danger' : 'text-success';
                    let amount_sign = item.type == 'expense' ? '-' : '+';
                    let formattedAmount = parseInt(item.amount).toLocaleString('id-ID');

                    html += `
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div class="d-flex align-items-center">
                            <img src="/storage/${item.category.image}" width="40" class="mr-2">
                            <div>
                                <strong>${item.category.name}</strong><br>
                                <small class="text-muted">${item.category.type}</small>
                            </div>
                        </div>
                         <div class="text-right">
                            <div class="${amount_class}">
                                ${amount_sign} Rp${formattedAmount}
                            </div>
                            <button class="btn btn-sm btn-outline-primary mt-1 view-btn" data-id="${item.id}">
                                Detail / Edit
                            </button>
                            <button class="btn btn-sm btn-outline-danger mt-1 delBtn" data-id="${item.id}">
                                Delete
                            </button>
                        </div>
                    </div>`;
                });
            });
        }
        $('#record-list').html(html);
        
        $('#total_income_display').text('Rp' + totalIncome.toLocaleString('id-ID'));
        $('#total_expense_display').text('Rp' + totalExpense.toLocaleString('id-ID'));
    }

    // buka modal detail
    $(document).on('click', '.view-btn', function() {
        let id = $(this).data('id');

        $.get('/record/' + id + '/show', function(data) {
            $('#record_id').val(data.id);
            $('#record_date').val(data.date);
            $('#type_edit').val(data.type);
            
            // Trigger change agar opsi kategori terfilter sesuai type saat modal dibuka
            $('#type_edit').trigger('change');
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


    // simpan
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
                    location.reload();
                }
            },
            error: function(err) {
                alert('Update failed!');    
            }
        });
    });

    // DELETE
    $(document).on('click', '.delBtn', function() {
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
