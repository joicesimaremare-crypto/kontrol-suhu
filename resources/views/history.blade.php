<tbody>

@if($histories->count())

@foreach($histories as $index => $history)

<tr>

    <td>{{ $index + 1 }}</td>

    <td>{{ $history->created_at->format('d-m-Y H:i:s') }}</td>

    <td>

        @if($history->activity_type=="Manual")

            <span class="badge bg-primary">
                Manual
            </span>

        @elseif($history->activity_type=="Adaptive")

            <span class="badge bg-warning text-dark">
                Adaptive
            </span>

        @else

            <span class="badge bg-secondary">
                System
            </span>

        @endif

    </td>

    <td>{{ $history->device }}</td>

    <td>{{ $history->activity }}</td>

    <td>{{ $history->user }}</td>

</tr>

@endforeach

@else

<tr>

    <td colspan="6" class="text-center">

        Belum ada data history.

    </td>

</tr>

@endif

</tbody>