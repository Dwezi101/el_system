<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.scss') }}">
    <link rel="stylesheet " href="https://unpkg.com/boxicons@latest/css/boxicons.min.css ">
    <link rel="stylesheet " href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css ">
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js "></script>
</head>
<body>
    <div class="container">
        <div class="left_sidebar">
            <div class="close_hamburger_btn">
                <i class='bx bx-x-circle'></i>
            </div>
            <div class="logo ">
                <h2 onclick="myFunction()">Registrar</h2>
            </div>
            <div class="menu_items ">
                <div class="menu_item active">
                    <i class='bx bxs-dashboard'></i>
                    <p>Dashboard</p>
                </div>
                <div class="menu_item ">
                    <i class='bx bx-bar-chart-alt-2'></i>
                    <p>Bulk Upload</p>
                    <i class='bx  bx-chart-stacked-rows'  ></i> 
                </div>
                <div class="menu_item ">
                    <i class="bx bx-spreadsheet"></i>
                    <p>Grades</p>
                </div>
                <div class="menu_item ">
                    <i class="bx bx-data"></i>
                    <p>Database</p>
                </div>
                <div class="menu_item ">
                    <i class='bx bx-file-blank'></i>
                    <p>Report</p>
                </div>
                <div class="menu_item ">
                    <i class='bx bx-cog'></i>
                    <p>Settings</p>
                </div>

                <div class="login_item ">
                    
                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="mt-4" id="logout-form">
                        @csrf
                        <div class="button logout">
                            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <img src="https://assets.codepen.io/9277864/logout.svg" alt="Logout Icon" width="28" height="30" />
                                <span>Logout</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="main_content">
            <div class="header">
                <h1>Dashboard</h1>
                <p>Welcome back, {{ Auth::user()->name ?? 'User' }} 👋</p>
            </div>

            <div class="cards">
                <div class="card">
                    <h3>Total Students</h3>
                    <p>1,245</p>
                </div>
                <div class="card">
                    <h3>Messages</h3>
                    <p>87</p>
                </div>
                <div class="card">
                    <h3>Events</h3>
                    <p>12 Upcoming</p>
                </div>
            </div>

            <!-- Footer -->
            <footer class="footer">
                <div class="footer-content">
                    <p>&copy; {{ date('Y') }} Harold Oswald Gonzales | All Rights Reserved.</p>
                </div>
            </footer>
        </div>
    </div>
    </div>

    

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>



