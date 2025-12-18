<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Card Statement Parser</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Credit Card Statement Parser</h1>
        <p class="subtitle">Extract key data points from your credit card statements (PDF)</p>
        
        <div class="upload-section">
            <form id="uploadForm" enctype="multipart/form-data">
                <div class="file-input-wrapper">
                    <input type="file" name="statement" id="statement" accept=".pdf" required>
                    <label for="statement" class="btn-primary">Choose PDF Statement</label>
                    <span id="fileName">No file chosen</span>
                </div>
                <button type="submit" class="btn-success">Parse Statement</button>
            </form>
        </div>

        <div id="loader" class="hidden">
            <div class="spinner"></div>
            <p>Parsing your statement...</p>
        </div>

        <div id="resultSection" class="hidden">
            <h2>Extraction Results</h2>
            <div class="result-card">
                <div id="issuerBadge" class="badge"></div>
                <div class="data-grid">
                    <div class="data-item">
                        <label>Issuer</label>
                        <span id="resIssuer">-</span>
                    </div>
                    <div class="data-item">
                        <label>Account (Last 4)</label>
                        <span id="resAccount">-</span>
                    </div>
                    <div class="data-item">
                        <label>Statement Date</label>
                        <span id="resDate">-</span>
                    </div>
                    <div class="data-item">
                        <label>New Balance</label>
                        <span id="resBalance">-</span>
                    </div>
                    <div class="data-item">
                        <label>Payment Due Date</label>
                        <span id="resDueDate">-</span>
                    </div>
                    <div class="data-item">
                        <label>Minimum Payment</label>
                        <span id="resMinPayment">-</span>
                    </div>
                </div>
            </div>
        </div>

        <div id="errorSection" class="hidden">
            <div class="error-message">
                <p id="errorMessage"></p>
            </div>
        </div>

        <div class="info-section">
            <h3>Supported Issuers</h3>
            <ul>
                <li>Chase</li>
                <li>American Express (Amex)</li>
                <li>Citi</li>
                <li>Wells Fargo</li>
                <li>Bank of America</li>
            </ul>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>

