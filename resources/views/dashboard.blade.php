<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- CSS -->
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f5f6fa;
        }

        .container {
            display: flex;
        }

        .sidebar {
            width: 220px;
            background: white;
            padding: 20px;
            height: 100vh;
        }

        .main {
            flex: 1;
            padding: 20px;
        }

        .welcome {
            padding: 30px;
            border-radius: 20px;
            color: white;
            background: linear-gradient(90deg, #2d8cff, #7b4dff);
        }

        .course {
            margin-top: 20px;
            background: white;
            padding: 15px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .progress {
            background: #ddd;
            height: 8px;
            border-radius: 10px;
            margin-top: 10px;
        }

        .bar {
            width: 65%;
            height: 100%;
            background: #2d8cff;
            border-radius: 10px;
        }

        button {
            margin-left: auto;
            padding: 10px 15px;
            background: #2d8cff;
            color: white;
            border: none;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>EduLearn</h2>
        <p>{{ auth()->user()->name }}</p>
    </div>

    <!-- Main -->
    <div class="main">

        <!-- Welcome -->
        <div class="welcome">
            <h1>Bonjour {{ auth()->user()->name }} 👋</h1>
        </div>

        <!-- Course -->
        <div class="course">
            <img src="https://via.placeholder.com/100">

            <div>
                <h3>Mathématiques Avancées</h3>
                <p>Dr. Ahmed</p>

                <div class="progress">
                    <div class="bar"></div>
                </div>
            </div>

            <button>Continuer</button>
        </div>

    </div>

</div>

</body>
</html>