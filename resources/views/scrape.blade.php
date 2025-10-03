<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Scraper</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .scraper-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 
                0 25px 50px rgba(0, 0, 0, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.2);
            max-width: 480px;
            width: 100%;
            transform: translateY(0);
            transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1);
        }

        .scraper-container:hover {
            transform: translateY(-8px);
            box-shadow: 
                0 35px 70px rgba(0, 0, 0, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.3);
        }

        .header {
            text-align: center;
            margin-bottom: 32px;
        }

        .header h1 {
            font-size: 2.2rem;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .header p {
            color: #64748b;
            font-size: 1.1rem;
            font-weight: 400;
        }

        .form-group {
            margin-bottom: 28px;
        }

        .form-label {
            display: block;
            font-size: 1.1rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 12px;
            position: relative;
        }

        .form-label::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 2px;
        }

        .select-wrapper {
            position: relative;
            margin-bottom: 24px;
        }

        .custom-select {
            width: 100%;
            padding: 16px 50px 16px 20px;
            font-size: 1.05rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background: white;
            color: #334155;
            cursor: pointer;
            transition: all 0.3s ease;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            font-weight: 500;
        }

        .custom-select:hover {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .custom-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 6px rgba(102, 126, 234, 0.15);
        }

        .select-arrow {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 24px;
            height: 24px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            transition: all 0.3s ease;
        }

        .select-arrow::after {
            content: '▼';
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .custom-select:focus + .select-arrow {
            transform: translateY(-50%) rotate(180deg);
        }

        .submit-button {
            width: 100%;
            padding: 18px 32px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .submit-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
        }

        .submit-button:hover::before {
            left: 100%;
        }

        .submit-button:active {
            transform: translateY(0);
        }

        .loading {
            display: none;
            text-align: center;
            margin-top: 20px;
        }

        .loading.show {
            display: block;
        }

        .spinner {
            border: 3px solid #f3f4f6;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            animation: spin 1s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            color: #64748b;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .scraper-container {
                padding: 28px 20px;
            }
            
            .header h1 {
                font-size: 1.8rem;
            }
        }

        /* Smooth animations for page load */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .scraper-container {
            animation: fadeInUp 0.8s ease-out;
        }
    </style>
</head>
<body>
    <div class="scraper-container">
        <div class="header">
            <h1>🔍 Data Scraper</h1>
            <p>Выберите регион для сбора данных</p>
        </div>

        <form action="{{ route('scrape') }}" method="POST" id="scrapeForm">
            @csrf
            
            <div class="form-group">
                <label for="region" class="form-label">Выберите границу</label>
                
                <div class="select-wrapper">
                    <select name="region" id="region" class="custom-select" required>
                        <option value="">-- Выберите регион --</option>
                        <option value="benyakoni">Бенякони</option>
                        <option value="brest">Брест</option>
                        <option value="grigorovschina">Григоровщина</option>
                        <option value="kamennyy_log">Каменный Лог</option>
                        <option value="kozlovichi">Козловичи</option>
                    </select>
                    <div class="select-arrow"></div>
                </div>
            </div>

            <button type="submit" class="submit-button">
                🚀 Начать сбор данных
            </button>
        </form>

        <div class="loading" id="loadingIndicator">
            <div class="spinner"></div>
            <div class="loading-text">Идет обработка данных...</div>
        </div>
    </div>

    <script>
        document.getElementById('scrapeForm').addEventListener('submit', function(e) {
            const submitButton = document.querySelector('.submit-button');
            const loadingIndicator = document.getElementById('loadingIndicator');
            
            // Show loading state
            submitButton.style.opacity = '0.7';
            submitButton.style.pointerEvents = 'none';
            submitButton.innerHTML = '⏳ Обработка...';
            loadingIndicator.classList.add('show');
        });

        // Add interactive effects
        document.querySelector('.custom-select').addEventListener('change', function() {
            if (this.value) {
                this.style.background = 'linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1))';
            } else {
                this.style.background = 'white';
            }
        });

        // Add focus effects
        const selectElement = document.querySelector('.custom-select');
        selectElement.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.02)';
        });

        selectElement.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    </script>
</body>
</html>