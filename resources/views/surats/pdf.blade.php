<!DOCTYPE html>
<html>
<head>
    <title>Surat - {{ $surat->nomor_surat }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 40px; font-size: 14px; }
        .kop { text-align: center; border-bottom: 3px solid #000; margin-bottom: 20px; padding-bottom: 10px; }
        .kop h2, .kop h4 { margin: 0; }
        .content { margin-top: 30px; line-height: 1.6; }
        .footer { margin-top: 50px; text-align: right; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>{{ $surat->perihal }}</h2>
    </div>

    <p><strong>Nomor:</strong> {{ $surat->nomor_surat }}</p>
    <p><strong>Kepada Yth:</strong> {{ $surat->tujuan }}</p>

    <div class="content">
        {!! nl2br(e($surat->isi_surat)) !!}
    </div>

    <div class="footer">
        <p> {{ now()->translatedFormat('d F Y') }}</p>
        <p>Hormat kami,</p>
        <br><br>
        <p><strong>{{ $surat->user->name }}</strong></p>
    </div>
</body>
</html>
