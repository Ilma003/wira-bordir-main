<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coming Soon</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logout-form {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .logout-btn {
            padding: 10px 20px;
            background: #333;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s ease;
        }

        .logout-btn:hover {
            background: #555;
        }

        .container {
            text-align: center;
            position: relative;
        }

        h1 {
            font-size: 3rem;
            color: #333;
            font-weight: 300;
            letter-spacing: 3px;
            position: relative;
            z-index: 2;
        }

        .soon {
            position: relative;
            display: inline-block;
        }

        .soon::before {
            content: '';
            position: absolute;
            background: #4CAF50;
            width: 100%;
            height: 80%;
            top: 10%;
            left: 0;
            transform: rotate(-2deg);
            z-index: -1;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2rem;
            }
            
            .logout-form {
                top: 10px;
                right: 10px;
            }
        }
    </style>
</head>
<body>
    <form method="POST" action="{{ route('logout') }}" class="logout-form">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>

    <div class="container">
        <h1>COMING <span class="soon">SOON</span></h1>
    </div>
</body>
</html>