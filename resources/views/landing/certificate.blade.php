<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            size: A4 landscape;
            margin: 16mm;
        }

        body {
            margin: 0;
            color: #283c32;
            font-family: "DejaVu Sans", sans-serif;
        }

        .certificate-paper {
            padding: 25mm 18mm;
            border: 3mm double #58936d;
            text-align: center;
        }

        .brand {
            margin: 0 0 8mm;
            color: #58936d;
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-family: "DejaVu Serif", serif;
            font-size: 30px;
        }

        .recipient {
            margin: 10mm 0 0;
            font-size: 16px;
        }

        .student-name {
            margin: 5mm 0;
            color: #58936d;
            font-family: "DejaVu Serif", serif;
            font-size: 38px;
        }

        .course-title {
            margin: 4mm 0 0;
            font-size: 23px;
        }

        .closing {
            margin-top: 10mm;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="certificate-paper">
        <p class="brand">EnglishPath</p>
        <h1>Sertifikat Penyelesaian</h1>
        <p class="recipient">Dengan bangga diberikan kepada</p>
        <h2 class="student-name">{{ $student->name }}</h2>
        <p>Atas keberhasilannya menyelesaikan seluruh materi kelas</p>
        <h3 class="course-title">{{ $course->title }}</h3>
        <p class="closing">Terus semangat belajar dan mengembangkan kemampuan bahasa Inggris.</p>
    </div>
</body>
</html>
