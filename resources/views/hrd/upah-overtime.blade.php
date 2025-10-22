<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Link Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
    <!-- Link icon bootstrap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <!-- Link Font -->
    <link href="https://fonts.googleapis.com/css?family=Poppins" rel="stylesheet" />
    <!-- Link css -->
    <link rel="stylesheet" href="/css/dashboard.css"/>
    <title>Upah Karyawan</title>
</head>
<body>
    <div class="side-bar">
        <!-- header section -->
        <header>
            <!-- foto -->
            <img src="{{ url('../image/user.png.png') }}" alt="">
            <!-- Nama & badge -->
            <h4>{{ auth()->user()->name }}</h4>
            <h4>{{ auth()->user()->badge }}</h4>
        </header>
        <!-- Menu Item -->
        <div class="menu">
            <!-- menu1 -->
            <div class="item">
                <a href="/admin/hrd"><i class="fas fa-desktop"></i>Dashboard</a>
            </div>
            <!-- Menu 2 -->
            <div class="item">
                <a href="{{ route('data-karyawan.index') }}"><i class="fa-solid fa-users-rectangle"></i>Data User</a>
            </div>
            <!-- Menu 3 -->
            <div class="item">
                <a class="sub-btn"><i class="fa-solid fa-clock"></i>Overtime<i class="fas fa-angle-right dropdown"></i></a>
                <div class="sub-menu">
                    <a href="{{ route('data-overtime.index') }}" class="sub-item"><i class="fa-solid fa-calendar-days"></i>Data Overtime</a>
                    <a href="{{ route('input-overtime.index') }}" class="sub-item"><i class="fa-solid fa-chart-simple"></i>Pengaturan Upah</a>
                    <a href="{{ route('upah-overtime.index') }}" class="sub-item"><i class="fa-solid fa-money-check-dollar"></i>Upah Overtime</a>
                </div>
            </div>
            <!-- Menu 4 -->
            <div class="item">
                <a href="/logout"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="header">
            <div class="nav">
                <div class="search">
                    <input type="text" placeholder="Search.." />
                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="content">
            <div class="data-overtime">
                <div class="title">
                    <h3>UPAH OVERTIME</h3>
                </div>
                <br />
                <div class="form-group">
                    <form>
                        <div class="row">
                            <div class="col">
                                <label>Dari Tanggal</label>
                                <input type="date" id="fromdate" class="form-control" />
                            </div>
                            <div class="col">
                                <label>Sampai Tanggal</label>
                                <input type="date" id="todate" class="form-control" />
                            </div>
                            <div class="col">
                                <label>Departemen</label>
                                <br>
                                <select id="departemen" class="form-control">
                                    <option value="">Pilih</option>
                                    <option value="EQM">EQM</option>
                                    <option value="Eutech">Eutech</option>
                                    <option value="SMT">SMT</option>
                                    <option value="WireHarnes">WireHarnes</option>
                                    <option value="BackEnd">BackEnd</option>
                                    <option value="OSCL">OSCL</option>
                                    <option value="Halliburton">Halliburton</option>
                                    <option value="Packing">Packing</option>
                                    <option value="Store">Store</option>
                                    <option value="Quality">Quality</option>
                                    <option value="HigherAssembly">HigherAssembly</option>
                                    <option value="Staff">Staff</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <br />
                <div class="btn btn-primary" id="tampilkan">Tampilkan</div>
                <div class="btn btn-success" id="btn-cetak"><i class="fa-solid fa-print"></i> Cetak</div>
                <table class="table table-striped table-hover mt-3 text-center table-bordered" id="upahOvertime">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Badge</th>
                            <th>Nama</th>
                            <th>Tanggal Overtime</th>
                            <th>Jabatan</th>
                            <th>Departemen</th>
                            <th>Jumlah Overtime</th>
                            <th>Jenis Overtime</th>
                            <th>Upah Overtime</th>
                        </tr>
                    </thead>
                    <tbody id="data">
                        @php
                            $no = 1
                        @endphp
                        @foreach ($UpahOvertime as $d)
                        <tr>
                            <td>{{ $no }}</td>
                            <td>{{ $d->badge }}</td>
                            <td>{{ $d->name }}</td>
                            <td>{{ $d->tanggal }}</td>
                            <td>{{ $d->jabatan }}</td>
                            <td>{{ $d->departemen }}</td>
                            <td>{{ $d->jumlah_overtime }}</td>
                            <td>{{ $d->jenis_overtime }}</td>
                            <td>Rp {{ number_format($d->upah_overtime, 2, ',', '.') }}</td>
                        </tr>
                        @php
                            $no = $no + 1
                        @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        // jQuery for toggle sub menus
        $(".sub-btn").click(function () {
            $(this).next(".sub-menu").slideToggle();
            $(this).find(".dropdown").toggleClass("rotate");
        });

        $("#btn-cetak").click(function () {
            const table = document.getElementById('upahOvertime');
            const clonedTable = table.cloneNode(true);
            let totalUpah = 0;

            //Hitung total Upah
            const rows = clonedTable.querySelectorAll('tbody tr');
            // kumpulkan tanggal untuk periode
            const tanggal = [];
            rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            // Mengambil tanggal
            const tanggalText = cells[3]?.textContent?.trim();
            if (tanggalText) tanggal.push(tanggalText);

            //Mengambil Nilai Upah Kolom terakhir
            const lastCell = cells[cells.length - 1];
                if (lastCell) {
                    const rawText = lastCell.textContent;
                    const cleanedText = rawText
                        .replace(/[Rp\s]/g, '')
                        .replace(/\./g, '')
                        .replace(/,/g, '.');

                    const value = parseFloat(cleanedText) || 0;
                    totalUpah += value;
                }
            });

            //Format Total Rupiah
            const formattedTotal = totalUpah.toLocaleString('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 2
            });
            // Hitung periode otomatis
        let periode = '-';
        if (tanggal.length > 0) {
        // Ubah string tanggal jadi Date
        const dates = tanggal.map(t => new Date(t));
        const minDate = new Date(Math.min(...dates));
        const maxDate = new Date(Math.max(...dates));

        const formatTanggal = (date) =>
            date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });

        periode = (minDate.getTime() === maxDate.getTime())
            ? formatTanggal(minDate)
            : `${formatTanggal(minDate)} - ${formatTanggal(maxDate)}`;
        }


            const printContents = clonedTable.outerHTML;

            const style = `
            <style>
                body {
                font-family: 'Poppins', sans-serif;
                margin: 20px;
                }
                h3, h4 {
                    text-align: center;
                    margin: 0.5;
                    line-height: 1.3;
                }
                .identity {
                        font-size: 14px;
                        margin-left: 3px;
                        width: fit-content;
                }
                .row {
                    display: grid;
                    grid-template-columns: 120px 10px auto; /* label | titik dua | isi */
                    margin: 2px 0;
                }

                table {
                width: 100%;
                border-collapse: collapse;
                font-size: 12px;
                }
                table th, table td {
                border: 1px solid #333;
                padding: 8px;
                text-align: center;
                }
                table th {
                background-color: #f2f2f2;
                }
                .total-section {
                margin-top: 20px;
                font-size: 14px;
                text-align: right;
                }
                .total-section strong {
                font-size: 15px;
                }
            </style>
            `;

            const html = `
            <html>
                <head>
                <title>Laporan Upah Overtime</title>
                ${style}
                </head>
                <body>
                <h3>LAPORAN UPAH OVERTIME</h3>
                <h4>PT. Surya Teknologi Batam</h4>

                <div class="identity">
                <div class="row"><span>Nama</span><span>:</span><span>{{ $d->name }}</span></div>
                <div class="row"><span>Badge</span><span>:</span><span>{{ $d->badge }}</span></div>
                <div class="row"><span>Departement</span><span>:</span>{{ $d->departemen }}<span</span></div>
                <div class="row"><span>Periode</span><span>:</span><span>${periode}</span></span></div>
            </div>

                ${printContents}
                <div class="total-section">
                    <strong>Total Upah Overtime: ${formattedTotal}</strong>
                </div>
                </body>
            </html>
            `;

            const newWindow = window.open('', '', 'height=700,width=900');
            newWindow.document.write(html);
            newWindow.document.close();
            newWindow.focus();
            newWindow.print();
            newWindow.close();
        });


        $('#tampilkan').click(function () {
            var fromdate = $('#fromdate').val();
            var todate = $('#todate').val();
            var departemen = $('#departemen').val();
            console.log(fromdate, todate, departemen);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                url: "{{ url('/filterupahovertime') }}",
                method: 'POST',
                data: {
                    fromdate,
                    todate,
                    departemen,
                },
                success: function(data) {
                    $('#upahOvertime tbody').empty();
                    var no = 1;
                    $.each(data, function(index, item) {
                        var row = $('<tr></tr>');
                        row.append($('<td></td>').text(no));
                        row.append($('<td></td>').text(item.badge));
                        row.append($('<td></td>').text(item.name));
                        row.append($('<td></td>').text(item.tanggal));
                        row.append($('<td></td>').text(item.jabatan));
                        row.append($('<td></td>').text(item.departemen));
                        row.append($('<td></td>').text(item.jumlah_overtime));
                        row.append($('<td></td>').text(item.jenis_overtime));
                        row.append($('<td></td>').text(item.upah_overtime));
                        $('#upahOvertime tbody').append(row);
                        no++;
                    });
                }
            });
        });
    </script>
</body>
</html>
