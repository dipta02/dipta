<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academy Pro | School Management Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --warning: #f72585;
            --danger: #f72585;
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

        /* Sidebar Styles */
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

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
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

        .notification {
            position: relative;
        }

        .notification i {
            font-size: 22px;
            color: var(--gray);
            cursor: pointer;
        }

        .notification-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--warning);
            color: white;
            font-size: 12px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
            display: flex;
            align-items: center;
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 28px;
        }

        .stat-card:nth-child(1) .stat-icon {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .stat-card:nth-child(2) .stat-icon {
            background-color: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .stat-card:nth-child(3) .stat-icon {
            background-color: rgba(247, 37, 133, 0.1);
            color: var(--warning);
        }

        .stat-card:nth-child(4) .stat-icon {
            background-color: rgba(63, 55, 201, 0.1);
            color: var(--secondary);
        }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-info p {
            color: var(--gray);
            font-size: 14px;
        }

        /* Charts and Tables Section */
        .charts-tables {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .chart-container,
        .table-container {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h3 {
            font-size: 18px;
            font-weight: 600;
        }

        .section-header a {
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        .section-header a:hover {
            text-decoration: underline;
        }

        /* Recent Activities */
        .activities {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--box-shadow);
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--gray-light);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 16px;
        }

        .activity-icon.student {
            background-color: rgba(67, 97, 238, 0.1);
            color: var(--primary);
        }

        .activity-icon.teacher {
            background-color: rgba(76, 201, 240, 0.1);
            color: var(--success);
        }

        .activity-icon.finance {
            background-color: rgba(247, 37, 133, 0.1);
            color: var(--warning);
        }

        .activity-icon.event {
            background-color: rgba(63, 55, 201, 0.1);
            color: var(--secondary);
        }

        .activity-info h4 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 3px;
        }

        .activity-info p {
            font-size: 13px;
            color: var(--gray);
        }

        .activity-time {
            margin-left: auto;
            font-size: 13px;
            color: var(--gray);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .charts-tables {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 80px;
                padding: 25px 0;
            }

            .logo h1,
            .nav-link span {
                display: none;
            }

            .logo {
                justify-content: center;
                padding: 0 0 30px;
            }

            .logo i {
                margin-right: 0;
                font-size: 32px;
            }

            .nav-link {
                justify-content: center;
                padding: 20px 0;
            }

            .nav-link i {
                margin-right: 0;
                font-size: 20px;
            }

            .main-content {
                margin-left: 80px;
            }
        }

        @media (max-width: 768px) {
            .stats-cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .top-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .user-info {
                align-self: flex-end;
            }
        }

        @media (max-width: 576px) {
            .stats-cards {
                grid-template-columns: 1fr;
            }

            .main-content {
                padding: 15px;
            }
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
                <li class="nav-item">
                    <a href="#" class="nav-link active">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="loginform.php" class="nav-link">
                        <i class="fas fa-users"></i>
                        <span>Students</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Teachers</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-book"></i>
                        <span>Courses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="insertschedule.php" class="nav-link">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Schedule</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="insertgallary.php" class="nav-link">
                        <i class="fas fa-file-invoice-dollar"></i>
                        <span>gallary</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="heroform.php" class="nav-link">
                        <i class="fas fa-chart-bar"></i>
                        <span>hero</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="page-title">
                    <h2>School Dashboard</h2>
                    <p>Welcome back, Admin! Here's what's happening today.</p>
                </div>
                <div class="user-info">
                    <div class="notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-count">5</span>
                    </div>
                    <div>
                        <h4>Alex Morgan</h4>
                        <p>Administrator</p>
                    </div>
                    <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="User Avatar">
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>1,248</h3>
                        <p>Total Students</p>
                        <p class="trend positive"><i class="fas fa-arrow-up"></i> 5.2% from last month</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-info">
                        <h3>84</h3>
                        <p>Teaching Staff</p>
                        <p class="trend positive"><i class="fas fa-arrow-up"></i> 2 new this month</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3>42</h3>
                        <p>Active Courses</p>
                        <p class="trend negative"><i class="fas fa-arrow-down"></i> 1 course completed</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>98.5%</h3>
                        <p>Fee Collection Rate</p>
                        <p class="trend positive"><i class="fas fa-arrow-up"></i> 2.1% from last quarter</p>
                    </div>
                </div>
            </div>

            <!-- Charts and Tables Section -->
            <div class="charts-tables">
                <!-- Chart Container -->
                <div class="chart-container">
                    <div class="section-header">
                        <h3>Student Enrollment Trend</h3>
                        <a href="#">View Details <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <canvas id="enrollmentChart"></canvas>
                </div>

                <!-- Table Container -->
                <div class="table-container">
                    <div class="section-header">
                        <h3>Upcoming Classes</h3>
                        <a href="#">View All <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--gray-light);">
                                <th style="text-align: left; padding: 12px 0; font-weight: 600;">Class</th>
                                <th style="text-align: left; padding: 12px 0; font-weight: 600;">Time</th>
                                <th style="text-align: left; padding: 12px 0; font-weight: 600;">Teacher</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid var(--gray-light);">
                                <td style="padding: 15px 0;">Mathematics 101</td>
                                <td style="padding: 15px 0;">10:00 AM</td>
                                <td style="padding: 15px 0;">Mr. Johnson</td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--gray-light);">
                                <td style="padding: 15px 0;">Physics Lab</td>
                                <td style="padding: 15px 0;">11:30 AM</td>
                                <td style="padding: 15px 0;">Dr. Williams</td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--gray-light);">
                                <td style="padding: 15px 0;">English Literature</td>
                                <td style="padding: 15px 0;">1:00 PM</td>
                                <td style="padding: 15px 0;">Ms. Rodriguez</td>
                            </tr>
                            <tr style="border-bottom: 1px solid var(--gray-light);">
                                <td style="padding: 15px 0;">Computer Science</td>
                                <td style="padding: 15px 0;">2:30 PM</td>
                                <td style="padding: 15px 0;">Mr. Chen</td>
                            </tr>
                            <tr>
                                <td style="padding: 15px 0;">History 201</td>
                                <td style="padding: 15px 0;">4:00 PM</td>
                                <td style="padding: 15px 0;">Dr. Miller</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="activities">
                <div class="section-header">
                    <h3>Recent Activities</h3>
                    <a href="#">View All <i class="fas fa-arrow-right"></i></a>
                </div>
                <ul class="activity-list">
                    <li class="activity-item">
                        <div class="activity-icon student">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-info">
                            <h4>New Student Enrollment</h4>
                            <p>Sarah Johnson enrolled in Grade 10</p>
                        </div>
                        <div class="activity-time">10 min ago</div>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon teacher">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="activity-info">
                            <h4>Teacher Assignment</h4>
                            <p>Mr. Davis assigned to Mathematics Department</p>
                        </div>
                        <div class="activity-time">1 hour ago</div>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon finance">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <div class="activity-info">
                            <h4>Fee Payment Received</h4>
                            <p>Payment of $1,250 received from Robert Smith</p>
                        </div>
                        <div class="activity-time">3 hours ago</div>
                    </li>
                    <li class="activity-item">
                        <div class="activity-icon event">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="schedule.php">
                            <h4>Parent-Teacher Meeting</h4>
                            <p>Meeting scheduled for Grade 12 on Friday</p>
                        </div>
                        <div class="activity-time">5 hours ago</div>
                    </li>
                </ul>
            </div>
        </main>
    </div>

    <script>
        // Enrollment Chart
        const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
        const enrollmentChart = new Chart(enrollmentCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Student Enrollment',
                    data: [1050, 1080, 1100, 1120, 1150, 1180, 1200, 1220, 1240, 1248, 1250, 1248],
                    borderColor: '#4361ee',
                    backgroundColor: 'rgba(67, 97, 238, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        grid: {
                            drawBorder: false
                        },
                        ticks: {
                            callback: function (value) {
                                return value.toLocaleString();
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Notification bell animation
        document.querySelector('.notification i').addEventListener('click', function () {
            this.style.transform = 'scale(1.2)';
            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 200);

            // Simulate clearing notifications
            const countElement = document.querySelector('.notification-count');
            if (countElement.textContent !== '0') {
                countElement.textContent = '0';
                countElement.style.backgroundColor = '#6c757d';
            }
        });

        // Make stat cards interactive
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('click', function () {
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
    </script>
</body>

</html>