<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết Quả Kiểm Tra</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ffffff 0%, #a3d8f4 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        .header {
            background: #007bff;
            color: white;
            padding: 15px;
            border-radius: 8px 8px 0 0;
            margin: -20px -20px 20px -20px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 16px;
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        .table th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }
        .score-cell {
            font-weight: bold;
            font-size: 18px;
            text-align: center;
            width: 80px;
        }
        .correct { color: #28a745; font-weight: bold; }
        .wrong { color: #dc3545; font-weight: bold; }
        .total { color: #007bff; font-weight: bold; }
        .grade {
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
        }
        .grade-excellent { background: #d4edda; color: #155724; border: 2px solid #c3e6cb; }
        .grade-good { background: #fff3cd; color: #856404; border: 2px solid #ffeaa7; }
        .grade-average { background: #f8d7da; color: #721c24; border: 2px solid #f5c6cb; }
        .grade-poor { background: #e2e3e5; color: #383d41; border: 2px solid #d6d8db; }
        .buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-primary:hover { background: #0056b3; }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover { background: #545b62; }
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255,255,255,0.9);
            border: 1px solid #ddd;
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
            color: #333;
            font-size: 12px;
        }
        .back-btn:hover { background: white; }
    </style>
</head>
<body>
    <a href="{{ route('index') }}" class="back-btn">← Về trang chủ</a>
    
    <div class="container">
        <div class="header">
            <h2>KẾT QUẢ THI</h2>
            <p>Bài kiểm tra An toàn giao thông</p>
        </div>

        @php
            $percentage = round(($score / $total) * 100, 1);
            $gradeClass = '';
            $gradeText = 'Chưa đạt';
            
            if ($percentage >= 80) {
                $gradeClass = 'excellent';
                $gradeText = 'Đạt';
            } elseif ($percentage >= 60) {
                $gradeClass = 'good';
                $gradeText = 'Đạt';
            } elseif ($percentage >= 40) {
                $gradeClass = 'average';
                $gradeText = 'Trung bình';
            } else {
                $gradeClass = 'poor';
                $gradeText = 'Chưa đạt';
            }
        @endphp

        <div class="grade {{ $gradeClass }}">
            <strong>{{ $gradeText }}</strong>
            <br>
            <small>({{ $percentage }}%)</small>
        </div>

        <table class="table">
            <tr>
                <th>Số câu hỏi:</th>
                <td class="score-cell total">{{ $total }}</td>
                <td rowspan="4" style="text-align: center; vertical-align: middle; width: 120px;">
                    <div style="font-size: 24px; font-weight: bold; color: #007bff;">
                        {{ $score }}/{{ $total }}
                    </div>
                    <div style="font-size: 12px; color: #666;">Điểm số</div>
                </td>
            </tr>
            <tr>
                <th>Đúng:</th>
                <td class="score-cell correct">{{ $score }}</td>
            </tr>
            <tr>
                <th>Sai:</th>
                <td class="score-cell wrong">{{ $total - $score }}</td>
            </tr>
            <tr>
                <th>Bài thi gồm:</th>
                <td class="score-cell">30 câu</td>
            </tr>
        </table>

        <div style="margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px; font-size: 14px; color: #666;">
            <strong>Thời gian:</strong> 20 phút 
           
        </div>

        <div class="buttons">
            <a href="{{ route('r_quiz') }}" class="btn btn-primary">🔄 Làm lại bài</a>
            <a href="{{ route('index') }}" class="btn btn-secondary">🏠 Trang chủ</a>
        </div>
    </div>
</body>
</html>