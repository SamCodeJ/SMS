<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>⚡ Timetable Export - {{ config('app.name', 'School Management System') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .day-header {
            background-color: #e9ecef;
            font-weight: bold;
            text-align: center;
            font-size: 14px;
        }
        .time-slot {
            font-weight: bold;
            background-color: #f8f9fa;
        }
        .subject {
            font-weight: bold;
            color: #007bff;
        }
        .teacher {
            color: #6c757d;
            font-size: 11px;
        }
        .room {
            color: #28a745;
            font-size: 11px;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>School Timetable</h1>
        <p>Generated on: {{ now()->format('F j, Y \a\t g:i A') }}</p>
    </div>

    @foreach($timetablesByDay as $day => $timetables)
        <h2>{{ ucfirst($day) }}</h2>
        <table>
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Subject</th>
                    <th>Class</th>
                    <th>Teacher</th>
                    <th>Room</th>
                </tr>
            </thead>
            <tbody>
                @foreach($timetables as $timetable)
                    <tr>
                        <td class="time-slot">
                            {{ \Carbon\Carbon::parse($timetable->start_time)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($timetable->end_time)->format('H:i') }}
                        </td>
                        <td class="subject">{{ $timetable->subject->name }}</td>
                        <td>{{ $timetable->class->name }}</td>
                        <td class="teacher">{{ $timetable->teacher->user->name }}</td>
                        <td class="room">{{ $timetable->room ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html> 