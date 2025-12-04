<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $title; ?></title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Feather Icons -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>

    <!-- PROFESSIONAL FUTURISTIC DASHBOARD CSS -->
    <style>
        /* BODY & BACKGROUND */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            background-size: 400% 400%;
            animation: gradientBG 20s ease infinite;
            color: #e0e7ff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* NAVBAR */
        .navbar {
            background: rgba(15, 23, 42, 0.75) !important;
            backdrop-filter: blur(25px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.4);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 1.2px;
            color: #fff !important;
            text-shadow: 0 0 8px rgba(255,255,255,0.3);
        }
        .navbar-nav .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            position: relative;
            transition: color 0.3s, transform 0.3s;
        }
        .navbar-nav .nav-link::after {
            content: '';
            display: block;
            height: 2px;
            width: 0%;
            background: linear-gradient(90deg, #00c6ff, #0072ff);
            transition: width 0.3s;
            position: absolute;
            bottom: 0;
            left: 0;
        }
        .navbar-nav .nav-link:hover {
            color: #fff;
            transform: scale(1.05);
        }
        .navbar-nav .nav-link:hover::after {
            width: 100%;
        }

        /* SIDEBAR */
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #0f172a, #1e3a8a);
            padding-top: 2rem;
            border-right: 1px solid rgba(255,255,255,0.1);
            box-shadow: inset -2px 0 20px rgba(0,0,0,0.4);
        }
        .sidebar a {
            color: #cbd5e1;
            display: block;
            padding: 16px 22px;
            margin: 8px 12px;
            border-radius: 20px;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.4s ease, box-shadow 0.4s;
        }
        .sidebar a:hover {
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
            color: #fff;
            transform: translateX(10px) scale(1.03);
            box-shadow: 0 12px 30px rgba(255,75,43,0.45);
        }
        .sidebar a i {
            margin-right: 10px;
            color: #fff;
        }

        /* DASHBOARD TITLE */
        h1.h2 {
            font-weight: 800;
            color: #fff;
            margin-bottom: 2rem;
            text-shadow: 2px 2px 15px rgba(0,0,0,0.5);
        }

        /* GLASS CARDS */
        .glass-card {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(30px);
            border-radius: 25px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.5);
            transition: all 0.5s ease;
        }
        .glass-card:hover {
            transform: translateY(-15px) scale(1.04);
            box-shadow: 0 20px 50px rgba(0,0,0,0.7);
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255,255,255,0.3);
        }

        /* STATISTICS */
        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(90deg, #00f5a0, #00d9f5, #0072ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .stat-label {
            font-size: 1rem;
            color: #cbd5e1;
            opacity: 0.85;
        }

        /* BUTTONS */
        .btn-primary {
            background: linear-gradient(90deg, #00f5a0, #0072ff);
            border: none;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,114,255,0.4);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 12px 35px rgba(0,114,255,0.6);
        }

        /* ICONS */
        [data-feather] {
            vertical-align: middle;
            stroke-width: 2;
            transition: all 0.3s;
        }

        /* NEUMORPHIC INPUTS */
        input, textarea, select {
            background: rgba(255,255,255,0.05);
            border: none;
            border-radius: 16px;
            padding: 0.6rem 1.2rem;
            color: #e0e7ff;
            box-shadow: inset 5px 5px 15px rgba(0,0,0,0.4), inset -5px -5px 15px rgba(255,255,255,0.05);
            transition: all 0.3s ease;
        }
        input:focus, textarea:focus, select:focus {
            outline: none;
            box-shadow: inset 5px 5px 18px rgba(0,0,0,0.5), inset -5px -5px 18px rgba(255,255,255,0.1);
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.4);
        }
    </style>
</head>
