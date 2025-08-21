@extends('layouts.admin')

@section('content')
    <input type="hidden" id="headerdata" value="{{ __('ORDER REPORT') }}">
    <div class="content-area">
        <div class="mr-breadcrumb">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="heading">{{ __('Worker Reports') }}</h4>
                    <ul class="links">
                        <li>
                            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li>
                            <a href="javascript:;">{{ __('Report Management') }}</a>
                        </li>
                        <li>
                            <a href="#">{{ __('Worker Reports') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Add Date Range and User Filter -->
        <div class="row mb-4">
             <div class="col-md-3">
        <label for="fromDate">{{ __('From Date') }}</label>
        <input type="date" id="fromDate" class="form-control datepicker">
    </div>
    <div class="col-md-3">
        <label for="toDate">{{ __('To Date') }}</label>
        <input type="date" id="toDate" class="form-control datepicker">
    </div>
            <div class="col-md-3">
               <label for="toDate">{{ __('User') }}</label>
                <select id="userSelect" class="form-control select2" style="width: 100%;">
                  <option value="">{{ __('Select User') }}</option>
                  @foreach($users as $user)
                  <option value="{{ $user->id }}" data-phone="{{ $user->phone }}" data-email="{{ $user->email }}">
                 {{ $user->name }} ({{ $user->phone }} - {{ $user->email }})
                </option>
                @endforeach
              </select>
           </div>
              <div class="col-md-3 col-sm-12" style="display:flex; flex-direction: column">
       <label for="fromDate" >{{ __('action') }}</label>
         <div>
        <button id="filterBtn" class="btn btn-primary">{{ __('Filter') }}</button>
        <button id="resetBtn" class="btn btn-secondary ml-2">{{ __('Reset') }}</button>
      </div>
    </div>
        </div>

        <div class="order-area">
            <div class="row">
                <div class="col-lg-12">
                    <div class="heading-area">
                        <h4 class="title">{{ __('Order Report') }}:</h4>
                        
                    </div>

                    <div class="mr-table allorder">
                        @include('includes.admin.form-success')
                        <div class="table-responsive">
                            <table id="geniustable" class="table table-hover dt-responsive" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th width="15%">{{ __('Order ID') }}</th>
                                        <th width="15%">{{ __('Paymant Method') }}</th>
                                        <th width="15%">{{ __('Total  Amount') }}</th>
                                        <th width="15%">{{ __('Total  Cost') }}</th>
                                        <th width="15%">{{ __('Payment Status') }}</th>
                                        <th width="15%">{{ __('Order Date') }}</th>
                                    </tr>
                                </thead>
                                                              <tfoot>
        <tr>
            <th colspan="2">{{ __('Total') }}</th>
            <th id="totalPayAmount">0</th>
            <th id="totalQty">0</th>
            <th colspan="2"></th>
        </tr>
    </tfoot>
                            </table>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
    <button id="exportPdfBtn" class="btn btn-success">{{ __('Export to PDF') }}</button>
</div>

                </div>
            </div>
        </div>
    </div>

    <!-- Include Modals Here -->

@endsection

@section('scripts')

<!-- Include CSS for Select2 -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />

<!-- Include JS libraries -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


<!-- Include jsPDF-AutoTable -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


<script type="text/javascript">
    $(document).ready(function () {
        // Initialize datepicker
        $('.datepicker').datepicker({
            format: 'yyyy-mm-dd',
            autoclose: true
        });

        // Initialize Select2 for userSelect dropdown
        $('#userSelect').select2({
            placeholder: "{{ __('Select User') }}",
            allowClear: true,
            width: 'resolve'
        });

        // DataTable initialization
        var table = $('#geniustable').DataTable({
            ordering: false,
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route('admin-order-report-datatables') }}', // Your route to get orders
                data: function (d) {
                    d.fromDate = $('#fromDate').val();
                    d.toDate = $('#toDate').val();
                    d.user = $('#userSelect').val(); // Filter by selected user
                }
            },
            columns: [
                { data: 'id', name: 'id' },
                { data: 'method', name: 'method' },
                { data: 'totalQty', name: 'totalQty' },
                { data: 'pay_amount', name: 'pay_amount' },
                { data: 'payment_status', name: 'payment_status' },
                { data: 'created_at', name: 'created_at' }
            ],
            language: {
                processing: ''
            },
                     footerCallback: function (row, data, start, end, display) {
                var api = this.api();

                // Total over all pages for `pay_amount`
                var totalPayAmount = api.column(3).data().reduce(function (a, b) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);

                // Total over all pages for `totalQty`
                var totalQty = api.column(2).data().reduce(function (a, b) {
                    return parseFloat(a) + parseFloat(b);
                }, 0);

                // Update footer
                $(api.column(3).footer()).html(totalPayAmount.toFixed(2));
                $(api.column(2).footer()).html(totalQty.toFixed(2));
            }
        });

        // Filter button click event
        $('#filterBtn').click(function () {
            table.draw(); // Redraw the table with current filters
        });
        
           $('#resetBtn').click(function () {
        // Clear the filter inputs
        $('#fromDate').val('');
        $('#toDate').val('');
        $('#userSelect').val(null).trigger('change'); // Reset the Select2 dropdown

        // Redraw the table without any filters
        table.draw();
    });

        // User select change event to filter orders
        $('#userSelect').change(function () {
            table.draw(); // Redraw the table with the selected user's orders
        });

        $('#exportPdfBtn').click(function () {
    const { jsPDF } = window.jspdf; // Access jsPDF from the global window.jspdf
    const doc = new jsPDF('p', 'mm', 'a4'); // Set units to mm and format to A4

    // Fetch all data without pagination
    $.ajax({
        url: '{{ route('admin-order-report-datatables') }}',
        method: 'GET',
        data: {
            fromDate: $('#fromDate').val(),
            toDate: $('#toDate').val(),
            user: $('#userSelect').val(),
            length: -1 // Fetch all records by setting length to -1
        },
        success: function (response) {
            // If the response contains data in an array format
            if (response.data && Array.isArray(response.data)) {
                const rows = response.data.map(function (order) {
                    // Strip HTML tags from the Payment Status column
                    const paymentStatusText = $('<div>').html(order.payment_status).text();

                    return [
                        order.id,
                        order.method,
                        order.totalQty,
                        order.pay_amount,
                        paymentStatusText, // Only text, no HTML tags
                        order.created_at
                    ];
                });

                const header = [
                    '{{ __('Order ID') }}',
                    '{{ __('Payment Method') }}',
                    '{{ __('Total Amount') }}',
                    '{{ __('Total Cost') }}',
                    '{{ __('Payment Status') }}',
                    '{{ __('Order Date') }}'
                ];

                // Generate the PDF with autoTable
                doc.autoTable({
                    head: [header],
                    body: rows
                });

                doc.save('order_report.pdf');
            } else {
                console.error("Unexpected response format:", response);
            }
        },
        error: function (xhr, status, error) {
            console.error("Failed to fetch data:", error);
        }
    });
});



    });
</script>

@endsection

<style>
  .col-md-3{
  margin-top: 15px;
  }
  
    .pagination{
    flex-wrap: wrap;
   
  }

  
  @media (max-width: 767px){
    div.dataTables_wrapper div.dataTables_paginate ul.pagination{
     justify-content: center;
    }
    
  .uneditable-input, input[type=month], input[type=time], input[type=week], input[type=number], input[type=email], input[type=url], input[type=search], input[type=tel], input[type=color], input[type=text], input[type=password], input[type=datetime], input[type=datetime-local], input[type=date], select, textarea{
    width: 350px;
    }
  }
    
</style> 

