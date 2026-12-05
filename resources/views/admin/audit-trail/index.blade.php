<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Trail - ETHES GATE</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f5;
            color: #26352e;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            max-height: 100vh;
            background: #1f4d3a;
            color: white;
            position: fixed;
            overflow-y: auto;
            padding: 28px 18px;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #d4af37;
            margin-bottom: 40px;
        }

        .menu-title {
            font-size: 11px;
            color: #b9c9bf;
            margin: 22px 10px 10px;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: #e8f0eb;
            text-decoration: none;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 7px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #32664f;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .topbar {
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            color: #1f4d3a;
        }

        .topbar p {
            color: #7b8981;
            font-size: 13px;
            margin-top: 7px;
        }

        .content-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.04);
        }

        .content-card h3 {
            color: #1f4d3a;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
        }

        th {
            background: #f4f6f5;
            color: #52645a;
        }

        td {
            color: #52645a;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #849087;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav div p {
            font-size: 13px;
            color: #7b8981;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    {{-- Navigasi Admin menggunakan komponen yang sama dengan halaman lainnya. --}}
    @include('components.admin.sidebar')


    <!-- Konten utama. -->
    <main class="main">

        <header class="topbar">
            <h1>Audit Trail</h1>
            <p>Riwayat aktivitas pengguna dalam sistem ETHES GATE.</p>
        </header>

        <section class="content-card">

            <h3>Riwayat Aktivitas</h3>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Keterangan</th>
                            <th>Alamat IP</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($logs as $log)
                            <tr>
                                <td>
                                    {{ $logs->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    {{ $log->user->name ?? 'Pengguna tidak tersedia' }}
                                </td>

                                <td>
                                    {{ $log->activity }}
                                </td>

                                <td>
                                    {{ $log->description ?? '-' }}
                                </td>

                                <td>
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td>
                                    {{ $log->created_at->format('d-m-Y H:i:s') }}
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada riwayat aktivitas.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

            </div>

            <div class="pagination">
                {{ $logs->links() }}
            </div>

        </section>

    </main>

</body>
</html>