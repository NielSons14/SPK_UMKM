<h2 style="text-align:center">
    Laporan Hasil Ranking Produk
</h2>

<table border="1" cellspacing="0" cellpadding="8" width="100%">

    <thead>
        <tr>
            <th>Ranking</th>
            <th>Produk</th>
            <th>Skor</th>
        </tr>
    </thead>

    <tbody>

        @foreach($hasil as $index => $item)

        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item['produk'] }}</td>
            <td>{{ number_format($item['skor'],3) }}</td>
        </tr>

        @endforeach

    </tbody>

</table>