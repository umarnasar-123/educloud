{{-- <h4 class="card-h5">Already Room Plan Offer No.</h4> --}}

<table class="table mt-5">
    <thead class="bg-success text-white">
        <tr>
            <th>Session No.</th>
            <th>Offer No.</th>
            <th>Course Title</th>
            <th>Reg Stds</th>
            <th>Rem Stds</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($reaming_offer_no as $offer)
            <tr>
                <td>{{ $offer->session_no }}</td>
                <td>{{ $offer->offer_no }}</td>
                <td>{{ $offer->course_title }}</td>
                <td>{{ $offer->reg_stds }}</td>
                <td>{{ $offer->rem_stds }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
