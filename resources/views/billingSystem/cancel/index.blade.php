@extends ('partial.invoice.main')
@section('content')

<div class="card">
    <div class="card-header">
        <h4>List Pengajuan Cancel</h4>
    </div>
    <div class="card-body">
        <div class="table">
            <table id="tableListCancel" class="table-hover">
                <thead>
                    <tr>
                        <th>Proforma No</th>
                        <th>Invoice No</th>
                        <th>Type Invoice</th>
                        <th>Alasan Cancel</th>
                        <th>Pengajuan</th>
                        <th>Waktu Pengajuan</th>
                        <th>Action</th>
                    </tr>
                    <tr id="filter-row">
                       @for ($i = 0; $i < 7; $i++)
                            <th></th>
                        @endfor
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>History Pengajuan Cancel</h4>
    </div>
    <div class="card-body">
        <div class="table">
            <table id="tableHistoryCancel" class="table-hover">
                <thead>
                    <tr>
                        <th>Proforma No</th>
                        <th>Invoice No</th>
                        <th>Type Invoice</th>
                        <th>Alasan Cancel</th>
                        <th>Pengajuan</th>
                        <th>Waktu Pengajuan</th>
                        <th>Status</th>
                        <th>Diproses Oleh</th>
                        <th>Diproses Pada</th>
                        <th>Remark</th>
                    </tr>
                    <tr id="filter-row2">
                       @for ($i = 0; $i < 10; $i++)
                            <th></th>
                        @endfor
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
 @include('billingSystem.pay.searchToPay')
@endsection
@section('custom_js')
@include('billingSystem.js.jsInvoice')
@include('materai.js')


<script>
    let excel = {
        extend: 'excelHtml5',
        autoFilter: true,
        sheetName: 'Exported data',
        className: 'btn btn-outline-success'
    };

    let pdf = {
        extend: 'pdfHtml5',
        text: 'Ekspor PDF',
        className: 'btn btn-outline-danger',
        orientation: 'landscape',
        pageSize: 'A1',
        download: 'open',
        exportOptions: {
            columns: function() {
                return true;
            }
        },
        customize: function(doc) {
            doc.defaultStyle.fontSize = 8;
            doc.styles.tableHeader.fontSize = 8;
            doc.styles.title.fontSize = 12;
            doc.pageMargins = [2, 2, 2, 2];
            doc.content[1].table.widths = Array(doc.content[1].table.body[0].length).fill('*');
        }
    };

    $(document).ready(function() {
        $('#tableListCancel').DataTable({
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, 'All']
            ],
            pageLength: 25,

            layout: {
                topStart: ['pageLength', 'buttons'],
                topEnd: 'search',
                bottomStart: 'info',
                bottomEnd: 'paging'
            },

            buttons: [
                'copy',
                'csv',
                excel,
                pdf,
                'print'
            ],

            orderCellsTop: true,
            processing: true,
            serverSide: true,
            scrollX: true,
            scrollY: '50vh',

            ajax: {
                url: "{{ route('invoiceService.cancel.data') }}",
                data: {status : ['N']}
            },

            columns: [
                {className: 'text-center', data: 'proforma_no', name: 'proforma_no'},
                {className: 'text-center', data: 'inv_no', name: 'inv_no'},
                {className: 'text-center', data: 'type', name: 'type'},
                {className: 'text-center', data: 'alasan_pengajuan', name: 'alasan_pengajuan'},
                {className: 'text-center', data: 'uid_pengajuan.name', name: 'uid_pengajuan.name'},
                {className: 'text-center', data: 'tanggal_pengajuan', name: 'tanggal_pengajuan'},
                {className: 'text-center', data: 'action', name: 'action'},
            ],

            initComplete: function() {
                let api = this.api();

                api.columns().every(function(index) {
                    if (index === 6) {
                        return;
                    }

                    let column = this;
                    let cell = $('#filter-row th').eq(index);
                    $('<input type="text" class="form-control form-control-sm">')
                        .appendTo(cell.empty())
                        .on('keyup change', function() {
                            column.search($(this).val()).draw();
                        });
                });
            }
        });

        $('#tableListCancel').on('init.dt', function() {
            setTimeout(function() {
                $('#tableListCancel').DataTable().columns.adjust();
            }, 100);
        });
    });
</script>
<script>
    $(document).ready(function() {
        $('#tableHistoryCancel').DataTable({
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, 'All']
            ],
            pageLength: 25,

            layout: {
                topStart: ['pageLength', 'buttons'],
                topEnd: 'search',
                bottomStart: 'info',
                bottomEnd: 'paging'
            },

            buttons: [
                'copy',
                'csv',
                excel,
                pdf,
                'print'
            ],

            orderCellsTop: true,
            processing: true,
            serverSide: true,
            scrollX: true,
            scrollY: '50vh',

            ajax: {
                url: "{{ route('invoiceService.cancel.data') }}",
                data: {status : ['C', 'Y']}
            },

            columns: [
                {className: 'text-center', data: 'proforma_no', name: 'proforma_no'},
                {className: 'text-center', data: 'inv_no', name: 'inv_no'},
                {className: 'text-center', data: 'type', name: 'type'},
                {className: 'text-center', data: 'alasan_pengajuan', name: 'alasan_pengajuan',
                    render: function(data, type, row) {
                        if (type !== 'display') return data;

                        return `<textarea class="form-control form-control-sm"
                            rows="3" style="min-width: 250px; resize: vertical;" readonly>${data ?? ''}</textarea>`;
                    }
                },
                {className: 'text-center', data: 'uid_pengajuan.name', name: 'uid_pengajuan.name'},
                {className: 'text-center', data: 'tanggal_pengajuan', name: 'tanggal_pengajuan'},
                {className: 'text-center', data: 'status', name: 'status',  
                    render: function(data, type, row) {
                        if (data === 'C') {
                            return '<span class="badge bg-danger">Ditolak</span>';
                        } else if (data === 'Y') {
                            return '<span class="badge bg-success">Disetujui</span>';
                        }
                        return '-';
                    }
                },
                {className: 'text-center', data: 'uid.name', name: 'uid.name'},
                {className: 'text-center', data: 'tanggal', name: 'tanggal'},
                {className: 'text-center', data: 'remark', name: 'remark', 
                    render: function(data, type, row) {
                        if (type !== 'display') return data;

                        return `<textarea class="form-control form-control-sm"
                            rows="3" style="min-width: 250px; resize: vertical;" readonly>${data ?? ''}</textarea>`;
                    }
                },
            ],

            initComplete: function() {
                let api = this.api();

                api.columns().every(function(index) {
                    let column = this;
                    let cell = $('#filter-row2 th').eq(index);
                    $('<input type="text" class="form-control form-control-sm">')
                        .appendTo(cell.empty())
                        .on('keyup change', function() {
                            column.search($(this).val()).draw();
                        });
                });
            }
        });

        $('#tableHistoryCancel').on('init.dt', function() {
            setTimeout(function() {
                $('#tableHistoryCancel').DataTable().columns.adjust();
            }, 100);
        });
    });
</script>
@endsection