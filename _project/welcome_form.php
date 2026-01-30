<?php
if (isset($_GET['name']))
{
    $name = htmlspecialchars($_GET['name']);
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Welcome</title>
        <meta charset='UTF-8'>
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                background: linear-gradient(to right, #e0eafc, #cfdef3);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
                text-align: center;
            }
            .welcome-message {
                background-color: white;
                padding: 40px;
                border-radius: 12px;
                box-shadow: 0 0 15px rgba(0,0,0,0.1);
                animation: fadeInScale 1.2s ease forwards;
                opacity: 0;
                transform: scale(0.8);
            }
            h1 {
                color: #333;
                font-size: 28px;
            }
            @keyframes fadeInScale {
                to {
                    opacity: 1;
                    transform: scale(1);
                }
            }
        </style>
        <script>
            setTimeout(function() {
                window.location.href = 'main_form.php';
            }, 3000);
        </script>
    </head>
    <body>
        <div class='welcome-message'>
            <h1>Welcome to our website, $name ❤️</h1>
        </div>
    </body>
    </html>";
} 
else 
{
    echo "<h1>Invalid access. Please submit the form.</h1>";
}
?>