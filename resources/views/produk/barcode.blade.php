<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression de Codes-Barres</title>

    <style>
        .text-center { text-align: center; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        td {
            width: 20%;               /* 5 colonnes */
            padding: 6px;
            vertical-align: top;
            text-align: center;
            border: 1px solid #ddd;
            box-sizing: border-box;
            word-wrap: break-word;
            min-height: 80px;
        }
        .barcode-cell p { margin: 0 0 6px; font-size: 12px; line-height: 1.1; }
        .barcode-cell img {
            display: block;
            margin: 0 auto 6px;
            max-width: 100%;
            height: auto;
        }
        .kode { font-size: 11px; color: #333; }
        .empty { border: none; background: transparent; }
        @media print {
            td { border: none; padding: 4px; }
            .barcode-cell p { font-size: 11px; }
            .kode { font-size: 10px; }
        }
    </style>
</head>
<body>
    <table>
        @foreach ($dataproduk->chunk(5) as $chunk)
            <tr>
                @foreach ($chunk as $produk)
                    <td class="barcode-cell">
                        <p class="text-center">
                            {{ $produk->nama_produk }}<br>
                            <strong>{{ format_uang($produk->harga_jual) }} XOF</strong>
                        </p>
                        <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($produk->kode_produk, 'C39') }}" 
                             alt="{{ $produk->kode_produk }}">
                        <div class="kode">{{ $produk->kode_produk }}</div>
                    </td>
                @endforeach

                {{-- compléter la ligne avec des cellules vides pour atteindre 5 colonnes --}}
                @for ($i = count($chunk); $i < 5; $i++)
                    <td class="barcode-cell empty"></td>
                @endfor
            </tr>
        @endforeach
    </table>
</body>
</html>