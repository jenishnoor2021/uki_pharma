@extends('layouts.admin')
@section('content')
@section('style')
<style>
    .form-check-input {
        width: 2em;
        height: 1em;
        background-color: #e4e4e4;
        border-radius: 1em;
        position: relative;
        appearance: none;
        outline: none;
        cursor: pointer;
        transition: background-color 0.3s ease-in-out;
    }

    .form-check-input:checked {
        background-color: #4caf50;
    }

    .form-check-input::before {
        content: '';
        position: absolute;
        top: 2px;
        left: 2px;
        width: 0.8em;
        height: 0.8em;
        background-color: white;
        border-radius: 50%;
        transition: transform 0.3s ease-in-out;
    }

    .form-check-input:checked::before {
        transform: translateX(1em);
    }
</style>
@endsection
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Medical Enquiries List</h4>
        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-check-all me-2"></i>
                    {{ session()->get('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if (session()->has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="mdi mdi-check-all me-2"></i>
                    {{ session()->get('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div id="right">
                    <div id="menu" class="mb-3">

                        <!-- <span id="menu-navi"
                            class="d-sm-flex flex-wrap text-center text-sm-start justify-content-sm-between">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-3">
                                <a class="btn btn-info waves-effect waves-light"
                                    href="{{ route('admin.medical_enquiries.create') }}"><i class="fa fa-plus editable"
                                        style="font-size:15px;">&nbsp;ADD</i></a>
                            </div>
                        </span> -->

                        <div class="d-flex flex-wrap align-items-end gap-2">

                            <form id="bulk-delete-form" action="{{ route('admin.medical_enquiries.bulkDelete') }}" method="POST">
                                @csrf
                                <input type="hidden" name="ids" id="bulk-delete-ids">
                                <button type="submit" class="btn btn-danger mb-3" onclick="return confirm('Are you sure to delete selected records?')">Delete Selected</button>
                            </form>

                            <form method="GET" action="{{ route('admin.medical_enquiries.index') }}" class="row g-3 align-items-end mb-3">
                                @csrf
                                <div class="col-md-3">
                                    <label for="from_date" class="form-label">From Date</label>
                                    <input type="date" name="from_date" id="from_date" value="{{ request('from_date') }}" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label for="to_date" class="form-label">To Date</label>
                                    <input type="date" name="to_date" id="to_date" value="{{ request('to_date') }}" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fa fa-filter me-1"></i> Filter
                                    </button>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.medical_enquiries.index') }}" class="btn btn-secondary w-100">
                                        <i class="fa fa-refresh me-1"></i> Reset
                                    </a>
                                </div>
                            </form>

                        </div>

                    </div>
                </div>

                @if(request('from_date') && request('to_date'))
                <p class="text-muted mb-3">
                    Showing records from <strong>{{ request('from_date') }}</strong> to <strong>{{ request('to_date') }}</strong>
                </p>
                @endif


                <table id="datatable" class="table table-bordered dt-responsive w-100 mt-3">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>Action</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Consumer</th>
                            <th>Product</th>
                            <th>Batch</th>
                            <th>Message</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($medicalEnquiries as $medical_enquiries)
                        <tr>
                            <td>
                                <input type="checkbox" name="ids[]" value="{{ $medical_enquiries->id }}" class="checkbox-item">
                            </td>
                            <td>
                                <!-- <a href="{{ route('admin.medical_enquiries.edit', $medical_enquiries->id) }}"
                                    class="btn btn-outline-primary waves-effect waves-light"><i
                                        class="fa fa-edit"></i></a> -->
                                <a href="{{ route('admin.medical_enquiries.destroy', $medical_enquiries->id) }}"
                                    onclick="return confirm('Sure ! You want to delete ?');"
                                    class="btn btn-outline-danger waves-effect waves-light"><i
                                        class="fa fa-trash"></i></a>
                            </td>
                            <td>{{ $medical_enquiries->fname }}</td>
                            <td>{{ $medical_enquiries->lname }}</td>
                            <td>{{ $medical_enquiries->email }}</td>
                            <td>{{ $medical_enquiries->contact }}</td>
                            <td>{{ $medical_enquiries->consumer }}</td>
                            <td>{{ $medical_enquiries->product }}</td>
                            <td>{{ $medical_enquiries->batch }}</td>
                            <td>
                                <p class="add-read-more show-less-content">{{ $medical_enquiries->message }}</p>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div> <!-- end col -->
</div> <!-- end row -->
@endsection

@section('script')
<script>
    document.getElementById('select-all').addEventListener('change', function() {
        const checked = this.checked;
        document.querySelectorAll('.checkbox-item').forEach(cb => cb.checked = checked);
    });

    document.getElementById('bulk-delete-form').addEventListener('submit', function(e) {
        const selectedIds = Array.from(document.querySelectorAll('.checkbox-item:checked')).map(cb => cb.value);
        if (selectedIds.length === 0) {
            e.preventDefault();
            alert('Please select at least one record to delete.');
        } else {
            document.getElementById('bulk-delete-ids').value = selectedIds.join(',');
        }
    });

    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.addEventListener('focus', function() {
            this.showPicker?.(); // opens native date picker (modern browsers)
        });
    });
</script>
@endsection