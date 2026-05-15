@extends('layouts.admin')

@section('page_title')
    @yield('report_title')
@endsection

@section('content')
<div class="container-fluid px-0">
    <div class="row g-3 align-items-center mb-4">
        <div class="col-12 col-md-4">
            <h4 class="fw-bold mb-1 text-dark fs-4">@yield('report_title')</h4>
            <p class="text-muted small mb-0">@yield('report_description')</p>
        </div>
        <div class="col-12 col-md-8 text-md-end no-print">
            <div class="d-flex flex-wrap justify-content-md-end gap-2">
                @php $currentRoute = Route::currentRouteName(); @endphp
                <div class="btn-group rounded-pill border p-1 bg-light shadow-xs me-2">
                    <a href="{{ route($currentRoute, ['period' => 'daily']) }}" class="btn btn-sm rounded-pill px-3 {{ request('period', 'daily') === 'daily' ? 'active btn-white shadow-sm' : '' }}">Daily</a>
                    <a href="{{ route($currentRoute, ['period' => 'weekly']) }}" class="btn btn-sm rounded-pill px-3 {{ request('period') === 'weekly' ? 'active btn-white shadow-sm' : '' }}">Weekly</a>
                    <a href="{{ route($currentRoute, ['period' => 'monthly']) }}" class="btn btn-sm rounded-pill px-3 {{ request('period') === 'monthly' ? 'active btn-white shadow-sm' : '' }}">Monthly</a>
                    <a href="{{ route($currentRoute, ['period' => 'yearly']) }}" class="btn btn-sm rounded-pill px-3 {{ request('period') === 'yearly' ? 'active btn-white shadow-sm' : '' }}">Yearly</a>
                </div>
                
                <div class="dropdown me-2">
                    <button class="btn btn-white shadow-sm border rounded-pill px-3 dropdown-toggle btn-sm h-100" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-calendar-days me-2 text-primary"></i> Custom Range
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-3 shadow-lg border-0 mt-2" style="min-width: 280px; border-radius: 15px;">
                        <form action="{{ route($currentRoute) }}" method="GET">
                            <input type="hidden" name="period" value="custom">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="x-small fw-bold text-muted text-uppercase mb-1" style="font-size: 9px;">Start Date</label>
                                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control form-control-sm rounded-3" required>
                                </div>
                                <div class="col-6">
                                    <label class="x-small fw-bold text-muted text-uppercase mb-1" style="font-size: 9px;">End Date</label>
                                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control form-control-sm rounded-3" required>
                                </div>
                                <div class="col-12 mt-2">
                                    <button type="submit" class="btn btn-primary btn-sm w-100 rounded-pill fw-bold">Apply Range</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="dropdown">
                    <button class="btn btn-dark shadow-sm rounded-pill px-4 btn-sm h-100 dropdown-toggle fw-bold" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-file-export me-2"></i> ஏற்றுமதி / அச்சிடுக (Export & Print)
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2 overflow-hidden" style="border-radius: 15px;">
                        <li><a class="dropdown-item py-2 px-4 fw-medium" href="javascript:window.print()"><i class="fa-solid fa-print me-3 text-muted"></i>அச்சிடுக (Print Report)</a></li>
                        <li><hr class="dropdown-divider mx-3"></li>
                        <li><a class="dropdown-item py-2 px-4 fw-medium" href="javascript:void(0)" onclick="exportTableToCSV('Report_Data.csv')"><i class="fa-solid fa-file-excel me-3 text-success"></i>Excel / CSV (XLSX)</a></li>
                        <li><a class="dropdown-item py-2 px-4 fw-medium" href="javascript:window.print()"><i class="fa-solid fa-file-pdf me-3 text-danger"></i>PDF Document</a></li>
                        <li><a class="dropdown-item py-2 px-4 fw-medium" href="javascript:void(0)" onclick="exportTableToCSV('Report_Data.xml')"><i class="fa-solid fa-file-code me-3 text-warning"></i>XML Format</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @yield('report_content')
</div>

<script>
    function exportTableToCSV(filename) {
        let csv = [];
        let rows = document.querySelectorAll("table tr");
        
        for (let i = 0; i < rows.length; i++) {
            let row = [], cols = rows[i].querySelectorAll("td, th");
            
            for (let j = 0; j < cols.length; j++) {
                // Clean data: remove newlines, multiple spaces
                let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").replace(/ +(?= )/g, '').trim();
                row.push('"' + data + '"');
            }
            csv.push(row.join(","));
        }

        // Download CSV file
        let csvFile = new Blob([csv.join("\n")], {type: "text/csv"});
        let downloadLink = document.createElement("a");
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
        downloadLink.click();
    }

    function updateReportClock() {
...
        const now = new Date();
        const options = { 
            day: '2-digit', 
            month: 'long', 
            year: 'numeric', 
            hour: '2-digit', 
            minute: '2-digit', 
            second: '2-digit', 
            hour12: true 
        };
        const timeString = now.toLocaleString('en-GB', options).replace(',', ' |');
        const clockElement = document.getElementById('reportClock');
        if (clockElement) {
            clockElement.innerText = timeString;
        }
    }
    setInterval(updateReportClock, 1000);
    updateReportClock();
</script>
@endsection
