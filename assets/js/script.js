document.addEventListener('DOMContentLoaded', () => {
    const uploadForm = document.getElementById('uploadForm');
    const statementInput = document.getElementById('statement');
    const fileNameDisplay = document.getElementById('fileName');
    const loader = document.getElementById('loader');
    const resultSection = document.getElementById('resultSection');
    const errorSection = document.getElementById('errorSection');
    const errorMessage = document.getElementById('errorMessage');

    // UI elements for results
    const elements = {
        issuer: document.getElementById('resIssuer'),
        account: document.getElementById('resAccount'),
        date: document.getElementById('resDate'),
        balance: document.getElementById('resBalance'),
        dueDate: document.getElementById('resDueDate'),
        minPayment: document.getElementById('resMinPayment'),
        issuerBadge: document.getElementById('issuerBadge')
    };

    statementInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            fileNameDisplay.textContent = e.target.files[0].name;
        } else {
            fileNameDisplay.textContent = 'No file chosen';
        }
    });

    uploadForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        const file = statementInput.files[0];
        if (!file) return;

        // Reset UI
        loader.classList.remove('hidden');
        resultSection.classList.add('hidden');
        errorSection.classList.add('hidden');

        const formData = new FormData();
        formData.append('statement', file);

        try {
            const response = await fetch('parser.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            loader.classList.add('hidden');

            if (data.success) {
                displayResults(data.data);
            } else {
                showError(data.error || 'Failed to parse statement.');
            }
        } catch (err) {
            loader.classList.add('hidden');
            showError('An error occurred while communicating with the server.');
            console.error(err);
        }
    });

    function displayResults(data) {
        elements.issuer.textContent = data.issuer || 'Unknown';
        elements.account.textContent = data.account_last_4 || 'N/A';
        elements.date.textContent = data.statement_date || 'N/A';
        elements.balance.textContent = data.new_balance || 'N/A';
        elements.dueDate.textContent = data.payment_due_date || 'N/A';
        elements.minPayment.textContent = data.min_payment || 'N/A';
        
        elements.issuerBadge.textContent = data.issuer || 'Unknown';

        resultSection.classList.remove('hidden');
    }

    function showError(message) {
        errorMessage.textContent = message;
        errorSection.classList.remove('hidden');
    }
});

