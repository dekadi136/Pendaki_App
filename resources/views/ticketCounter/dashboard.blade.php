<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Ticket Counter</title>
</head>

<body>

    <h2>Dashboard Ticket Counter</h2>

    <p>Selamat datang, {{ auth('ticket_counter')->user()->name }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Asal</th>
                <th>Tiket</th>
                <th>Tanggal Naik</th>
                <th>Tanggal Turun</th>
                <th>Penanggung Jawab (Guide)</th>
                <th>Konfirmasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($climbings as $climbing)
                <tr>
                    <td style="color:var(--text-muted);font-size:12px">
                        {{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}
                    </td>
                    <td>
                        <div class="td-name">
                            @if ($climbing->status == 'climbing')
                                <div class="avatar-sm av-3">CL</div>
                            @else
                                <div class="avatar-sm av-2">DN</div>
                            @endif
                            <span class="name-text">{{ $climbing->name }}</span>
                        </div>
                    </td>
                    <td><span class="badge-origin">{{ $climbing->residence }}</span></td>
                    <td><span class="badge-ticket">{{ $climbing->ticket->name }}</span></td>
                    <td class="date-cell">
                        {{ \Carbon\Carbon::parse($climbing->check_in_date)->format('d M Y') }}</td>
                    <td class="date-cell">
                        @if ($climbing->check_out_date)
                            {{ \Carbon\Carbon::parse($climbing->check_out_date)->format('d M Y') }}
                        @else
                            Belum Turun
                        @endif
                    </td>
                    <td><span class="badge-guide">{{ $climbing->group->guide->name }}</span></td>
                    <td>
                        @if (!$climbing->check_out_date)
                            <form action="{{ route('climbing.finish', $climbing->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit">Finished</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach


        </tbody>
    </table>

    <form method="POST" action="{{ route('ticket.logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>

</html>
