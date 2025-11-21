    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Logging Out | EDU Cloud</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Orbitron:wght@500;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            :root {
                --primary: #4361ee;
                --primary-light: #4895ef;
                --secondary: #3f37c9;
                --accent: #f72585;
                --dark: #1a1a2e;
                --light: #f8f9fa;
                --success: #4cc9f0;
                
                --transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
                color: white;
                height: 100vh;
                overflow: hidden;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .logout-container {
                text-align: center;
                max-width: 600px;
                padding: 2rem;
                position: relative;
                z-index: 10;
            }

            .logo-container {
                width: 120px;
                height: 120px;
                margin: 0 auto 2rem;
                animation: float 3s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-15px); }
            }

            .logout-message {
                margin-bottom: 2rem;
            }

            .logout-message h1 {
                font-family: 'Orbitron', sans-serif;
                font-size: 2.5rem;
                margin-bottom: 1rem;
                background: linear-gradient(90deg, var(--primary), var(--success));
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .logout-message p {
                font-size: 1.1rem;
                opacity: 0.8;
                max-width: 80%;
                margin: 0 auto;
            }

            .progress-container {
                width: 100%;
                height: 8px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 10px;
                overflow: hidden;
                margin: 2rem 0;
            }

            .progress-bar {
                height: 100%;
                width: 0;
                background: linear-gradient(90deg, 
                    var(--primary) 0%, 
                    var(--success) 50%, 
                    var(--primary) 100%);
                transition: width 0.3s ease;
            }

            .redirect-message {
                font-size: 0.9rem;
                opacity: 0.7;
                margin-top: 1rem;
            }

            .particles {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: 1;
            }

            .particle {
                position: absolute;
                width: 2px;
                height: 2px;
                background: white;
                border-radius: 50%;
                opacity: 0;
                animation: particle-move 10s linear infinite;
            }

            @keyframes particle-move {
                0% { transform: translateY(100vh) scale(0.5); opacity: 0; }
                10% { opacity: 0.8; }
                90% { opacity: 0.8; }
                100% { transform: translateY(-100px) scale(1.2); opacity: 0; }
            }

            .social-links {
                margin-top: 2rem;
                display: flex;
                justify-content: center;
                gap: 1rem;
            }

            .social-link {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                transition: var(--transition);
            }

            .social-link:hover {
                background: var(--accent);
                transform: translateY(-5px) scale(1.1);
            }

            @media (max-width: 768px) {
                .logout-message h1 {
                    font-size: 2rem;
                }
                
                .logo-container {
                    width: 100px;
                    height: 100px;
                }
            }
        </style>
    </head>
    <body>
        <div class="particles" id="particles"></div>
        
        <div class="logout-container">
            <div class="logo-container">
                <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="cloudMain" x1="0" y1="0" x2="120" y2="120" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#4cc9f0"/>
                            <stop offset="1" stop-color="#4361ee"/>
                        </linearGradient>
                        <linearGradient id="cloudAccent" x1="0" y1="60" x2="120" y2="60" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#f72585"/>
                            <stop offset="1" stop-color="#4cc9f0"/>
                        </linearGradient>
                    </defs>
                    <path d="M30 80 Q20 60 40 55 Q35 35 60 35 Q80 25 90 50 Q110 50 105 75 Q120 80 100 90 Q90 110 60 100 Q40 110 30 90 Q10 90 30 80 Z" 
                        fill="url(#cloudMain)" 
                        stroke="url(#cloudAccent)" 
                        stroke-width="2.5"/>
                    <text x="60" y="75" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="22" font-weight="900" fill="#fff" letter-spacing="2">EDU</text>
                    <text x="60" y="98" text-anchor="middle" font-family="Orbitron, Arial, sans-serif" font-size="14" font-weight="700" fill="#4cc9f0" letter-spacing="1">Cloud</text>
                </svg>
            </div>
            
            <div class="logout-message">
                <h1>Logging You Out</h1>
                <p>Securing your session and preparing to redirect you to the login page...</p>
            </div>
            
            <div class="progress-container">
                <div class="progress-bar" id="progressBar"></div>
            </div>
            
            <p class="redirect-message">You'll be redirected automatically</p>
            
            <div class="social-links">
                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-link"><i class="fab fa-github"></i></a>
                <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <script>
            const particlesContainer = document.getElementById('particles');
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.width = `${Math.random() * 3 + 1}px`;
                particle.style.height = particle.style.width;
                particle.style.animationDelay = `${Math.random() * 10}s`;
                particle.style.animationDuration = `${Math.random() * 10 + 5}s`;
                particlesContainer.appendChild(particle);
            }

            const progressBar = document.getElementById('progressBar');
            let progress = 0;
            const interval = setInterval(() => {
                progress += 2;
                progressBar.style.width = `${progress}%`;
                
                if (progress >= 100) {
                    clearInterval(interval);
                    window.location.href = "/";
                }
            }, 50);
        </script>
        
    </body>
    </html>