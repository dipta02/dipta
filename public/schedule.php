<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Pro | School Schedule</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --warning: #f72585;
            --danger: #e63946;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --border-radius: 12px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            color: var(--dark);
            line-height: 1.6;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 25px 0;
            position: fixed;
            height: 100%;
            overflow-y: auto;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            padding: 0 25px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo i {
            font-size: 28px;
            margin-right: 12px;
        }

        .logo h1 {
            font-size: 22px;
            font-weight: 700;
        }

        .nav-menu {
            list-style: none;
            padding: 30px 0;
        }

        .nav-item {
            margin-bottom: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            transition: var(--transition);
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid var(--success);
        }

        .nav-link i {
            margin-right: 15px;
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 10px;
            padding: 25px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background-color: white;
            padding: 20px 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }

        .page-title h2 {
            font-size: 24px;
            font-weight: 600;
            color: var(--dark);
        }

        .page-title p {
            color: var(--gray);
            font-size: 14px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--gray-light);
        }

        /* Schedule Controls */
        .schedule-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background-color: white;
            padding: 20px 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            flex-wrap: wrap;
            gap: 15px;
        }

        .view-toggle {
            display: flex;
            background-color: var(--gray-light);
            border-radius: 30px;
            padding: 5px;
        }

        .view-btn {
            padding: 10px 20px;
            border: none;
            background: none;
            border-radius: 25px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .view-btn.active {
            background-color: var(--primary);
            color: white;
        }

        .date-navigation {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .date-nav-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            background-color: var(--gray-light);
            color: var(--dark);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }

        .date-nav-btn:hover {
            background-color: var(--primary);
            color: white;
        }

        .current-date {
            font-weight: 600;
            min-width: 180px;
            text-align: center;
        }

        .schedule-filters {
            display: flex;
            gap: 15px;
        }

        .filter-select {
            padding: 10px 15px;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            background-color: white;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
        }

        /* Schedule Views */
        .schedule-view {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            margin-bottom: 30px;
        }

        /* Weekly Schedule */
        .weekly-schedule {
            display: none;
        }

        .weekly-schedule.active {
            display: block;
        }

        .week-header {
            display: grid;
            grid-template-columns: 100px repeat(5, 1fr);
            background-color: var(--primary);
            color: white;
            padding: 15px 0;
            text-align: center;
        }

        .time-cell,
        .week-day {
            font-weight: 500;
            padding: 10px;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        .week-day:last-child,
        .time-cell:last-child {
            border-right: none;
        }

        .week-body {
            max-height: 600px;
            overflow-y: auto;
        }

        .week-row {
            display: grid;
            grid-template-columns: 100px repeat(5, 1fr);
            border-bottom: 1px solid var(--gray-light);
        }

        .week-row:last-child {
            border-bottom: none;
        }

        .time-cell {
            padding: 20px 10px;
            text-align: center;
            font-weight: 500;
            background-color: #f9fafc;
            border-right: 1px solid var(--gray-light);
        }

        .day-cell {
            padding: 10px;
            min-height: 100px;
            border-right: 1px solid var(--gray-light);
            position: relative;
        }

        .day-cell:last-child {
            border-right: none;
        }

        .schedule-item {
            position: absolute;
            left: 5px;
            right: 5px;
            padding: 10px;
            border-radius: 8px;
            color: white;
            font-size: 13px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
        }

        .schedule-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }

        /* Subject colors */
        .subject-math {
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
        }

        .subject-science {
            background: linear-gradient(135deg, #4cc9f0, #3a86ff);
        }

        .subject-english {
            background: linear-gradient(135deg, #f72585, #b5179e);
        }

        .subject-history {
            background: linear-gradient(135deg, #ff9e00, #ff5400);
        }

        .subject-art {
            background: linear-gradient(135deg, #2ec4b6, #20a39e);
        }

        .subject-pe {
            background: linear-gradient(135deg, #7209b7, #560bad);
        }

        /* Daily Schedule */
        .daily-schedule {
            display: none;
            padding: 25px;
        }

        .daily-schedule.active {
            display: block;
        }

        .day-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-light);
        }

        .day-title {
            font-size: 22px;
            font-weight: 600;
        }

        .daily-classes {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .class-card {
            display: flex;
            background-color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
        }

        .class-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .class-time {
            width: 120px;
            padding: 20px;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            text-align: center;
        }

        .class-time .time {
            font-size: 18px;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .class-time .duration {
            font-size: 13px;
            color: var(--gray);
        }

        .class-details {
            flex: 1;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .class-info h4 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .class-info p {
            color: var(--gray);
            font-size: 14px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }

        .class-info i {
            margin-right: 8px;
        }

        .class-status {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .class-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-ongoing {
            background-color: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .badge-upcoming {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .badge-completed {
            background-color: rgba(108, 117, 125, 0.1);
            color: var(--gray);
        }

        .join-btn {
            padding: 8px 20px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 20px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
        }

        .join-btn:hover {
            background-color: var(--secondary);
        }

        /* List Schedule */
        .list-schedule {
            display: none;
            padding: 25px;
        }

        .list-schedule.active {
            display: block;
        }

        .list-table {
            width: 100%;
            border-collapse: collapse;
        }

        .list-table th {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid var(--gray-light);
        }

        .list-table td {
            padding: 15px;
            border-bottom: 1px solid var(--gray-light);
        }

        .list-table tr:hover {
            background-color: #f9fafc;
        }

        .subject-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i>
                <h1>Academy Pro</h1>
            </div>
            <ul class="nav-menu">
                <li class="nav-item"><a href="#" class="nav-link"><i
                            class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-users"></i><span>Students</span></a>
                </li>
                <li class="nav-item"><a href="#" class="nav-link"><i
                            class="fas fa-chalkboard-teacher"></i><span>Teachers</span></a></li>
                <li class="nav-item"><a href="#" class="nav-link active"><i
                            class="fas fa-calendar-alt"></i><span>Schedule</span></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><i class="fas fa-book"></i><span>Courses</span></a>
                </li>
                <li class="nav-item"><a href="#" class="nav-link"><i
                            class="fas fa-file-invoice-dollar"></i><span>Finance</span></a></li>
                <li class="nav-item"><a href="#" class="nav-link"><i
                            class="fas fa-chart-bar"></i><span>Reports</span></a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="top-bar">
                <div class="page-title">
                    <h2>School Schedule</h2>
                    <p>Manage and view class schedules, events, and timetables</p>
                </div>
                <div class="user-info">
                    <div>
                        <h4>Dipta Lama</h4>
                        <p>Administrator</p>
                    </div>
                    <img src="../image/dipta.jpg"
                        alt="User Avatar">

                </div>
            </div>

            <div class="schedule-controls">
                <div class="view-toggle">
                    <button class="view-btn active" id="weeklyViewBtn"><i class="fas fa-calendar-week"></i> Weekly
                        View</button>
                    <button class="view-btn" id="dailyViewBtn"><i class="fas fa-calendar-day"></i> Daily View</button>
                    <button class="view-btn" id="listViewBtn"><i class="fas fa-list"></i> List View</button>
                </div>
                <div class="date-navigation">
                    <button class="date-nav-btn" id="prevWeek"><i class="fas fa-chevron-left"></i></button>
                    <div class="current-date" id="currentDate"></div>
                    <button class="date-nav-btn" id="nextWeek"><i class="fas fa-chevron-right"></i></button>
                </div>
                <div class="schedule-filters">
                    <select class="filter-select" id="gradeFilter">
                        <option value="all">All Grades</option>
                        <option value="9">Grade 9</option>
                        <option value="10">Grade 10</option>
                        <option value="11">Grade 11</option>
                        <option value="12">Grade 12</option>
                    </select>
                    <select class="filter-select" id="teacherFilter">
                        <option value="all">All Teachers</option>
                        <option value="johnson">Mr. Rakesh</option>
                        <option value="williams">Mr. Mahesh</option>
                        <option value="rodriguez">Ms. Bejata</option>
                        <option value="chen">Ms. Dipta</option>
                        <option value="bina">Ms. Bina</option>
                        <option value="sushila">Ms. Sushila</option>
                    </select>
                </div>
            </div>

            <!-- Weekly Schedule -->
            <div class="schedule-view weekly-schedule active" id="weeklySchedule">
                <div class="week-header">
                    <div class="week-day">sunday</div>
                    <div class="week-day">Monday</div>
                    <div class="week-day">Tuesday</div>
                    <div class="week-day">Wednesday</div>
                    <div class="week-day">Thursday</div>
                    <div class="week-day">Friday</div>
                </div>
                <div class="week-body"></div>
            </div>

            <!-- Daily Schedule -->
            <div class="schedule-view daily-schedule" id="dailySchedule">
                <div class="day-header">
                    <div class="day-title" id="dailyTitle"></div>
                    <div class="day-nav">
                        <button class="date-nav-btn" id="prevDay"><i class="fas fa-chevron-left"></i></button>
                        <button class="date-nav-btn" id="nextDay"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="daily-classes" id="dailyClasses"></div>
            </div>

            <!-- List Schedule -->
            <div class="schedule-view list-schedule" id="listSchedule">
                <table class="list-table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Subject</th>
                            <th>Teacher</th>
                            <th>Room</th>
                            <th>Grade</th>
                        </tr>
                    </thead>
                    <tbody id="listTableBody"></tbody>
                </table>
            </div>

        </main>
    </div>

    <script>
        // Sample schedule data
        const scheduleData = [
            { time: '08:00', duration: 40, subject: 'Math', teacher: 'Mr. Rakesh', room: '101', grade: 9 },
            { time: '08:45', duration: 40, subject: 'Science', teacher: 'Ms. Bejata', room: '102', grade: 10 },
            { time: '09:30', duration: 40, subject: 'English', teacher: 'Mr. Mahesh', room: '103', grade: 11 },
            { time: '10:15', duration: 40, subject: 'History', teacher: 'Ms. Dipta', room: '104', grade: 12 },
            { time: '11:00', duration: 40, subject: 'Art', teacher: 'Ms. Bina', room: '105', grade: 9 },
            { time: '11:45', duration: 40, subject: 'PE', teacher: 'Ms. Sushila', room: 'Gym', grade: 10 }
        ];

        const weeklySchedule = document.querySelector('#weeklySchedule .week-body');
        const dailySchedule = document.getElementById('dailySchedule');
        const dailyClasses = document.getElementById('dailyClasses');
        const dailyTitle = document.getElementById('dailyTitle');
        const listSchedule = document.getElementById('listSchedule');
        const listTableBody = document.getElementById('listTableBody');
        const currentDateDisplay = document.getElementById('currentDate');

        const weeklyViewBtn = document.getElementById('weeklyViewBtn');
        const dailyViewBtn = document.getElementById('dailyViewBtn');
        const listViewBtn = document.getElementById('listViewBtn');

        let currentDayIndex = 0;

        function renderDailySchedule(dayIndex) {
            dailyClasses.innerHTML = '';
            const dayName = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'][dayIndex];
            dailyTitle.textContent = `${dayName}, ${new Date().toLocaleDateString()}`;
            scheduleData.forEach(classItem => {
                const classCard = document.createElement('div');
                classCard.className = 'class-card';

                // Status: upcoming / ongoing / completed
                const now = new Date();
                const [hour, minute] = classItem.time.split(':').map(Number);
                const classStart = new Date();
                classStart.setHours(hour, minute, 0, 0);
                const classEnd = new Date(classStart.getTime() + classItem.duration * 60000);

                let statusText = '';
                let status = '';
                if (now < classStart) { statusText = 'Upcoming'; status = 'upcoming'; }
                else if (now >= classStart && now <= classEnd) { statusText = 'Ongoing'; status = 'ongoing'; }
                else { statusText = 'Completed'; status = 'completed'; }

                classCard.innerHTML = `
                <div class="class-time">
                    <div class="time">${classItem.time}</div>
                    <div class="duration">${classItem.duration} mins</div>
                </div>
                <div class="class-details">
                    <div class="class-info">
                        <h4>${classItem.subject}</h4>
                        <p><i class="fas fa-user"></i> ${classItem.teacher}</p>
                        <p><i class="fas fa-door-open"></i> ${classItem.room}</p>
                    </div>
                    <div class="class-status">
                        <span class="class-badge badge-${status}">${statusText}</span>
                        <button class="join-btn">Join</button>
                    </div>
                </div>
            `;
                dailyClasses.appendChild(classCard);
            });
        }

        function renderListSchedule() {
            listTableBody.innerHTML = '';
            scheduleData.forEach(classItem => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                <td>${classItem.time}</td>
                <td><span class="subject-badge subject-${classItem.subject.toLowerCase()}">${classItem.subject}</span></td>
                <td>${classItem.teacher}</td>
                <td>${classItem.room}</td>
                <td>Grade ${classItem.grade}</td>
            `;
                listTableBody.appendChild(tr);
            });
        }

        function switchView(view) {
            weeklySchedule.classList.remove('active');
            dailySchedule.classList.remove('active');
            listSchedule.classList.remove('active');

            weeklyViewBtn.classList.remove('active');
            dailyViewBtn.classList.remove('active');
            listViewBtn.classList.remove('active');

            if (view === 'weekly') { weeklySchedule.classList.add('active'); weeklyViewBtn.classList.add('active'); }
            else if (view === 'daily') { dailySchedule.classList.add('active'); dailyViewBtn.classList.add('active'); renderDailySchedule(currentDayIndex); }
            else if (view === 'list') { listSchedule.classList.add('active'); listViewBtn.classList.add('active'); renderListSchedule(); }
        }

        weeklyViewBtn.addEventListener('click', () => switchView('weekly'));
        dailyViewBtn.addEventListener('click', () => switchView('daily'));
        listViewBtn.addEventListener('click', () => switchView('list'));

        document.getElementById('prevDay').addEventListener('click', () => { currentDayIndex = (currentDayIndex + 4) % 5; renderDailySchedule(currentDayIndex); });
        document.getElementById('nextDay').addEventListener('click', () => { currentDayIndex = (currentDayIndex + 1) % 5; renderDailySchedule(currentDayIndex); });

        // Set current date display
        function updateCurrentDate() {
            const today = new Date();
            currentDateDisplay.textContent = today.toDateString();
        }
        updateCurrentDate();

        // Initial render
        switchView('weekly');
    </script>
</body>

</html>