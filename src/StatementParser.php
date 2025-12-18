<?php
namespace App;

use Smalot\PdfParser\Parser;

class StatementParser {
    private $parser;
    private $text;
    
    public function __construct() {
        $this->parser = new Parser();
    }

    public function parse($filePath) {
        try {
            $pdf = $this->parser->parseFile($filePath);
            $this->text = $pdf->getText();
            
            $issuer = $this->detectIssuer($this->text);
            $data = $this->extractData($issuer, $this->text);
            
            return [
                'success' => true,
                'data' => array_merge(['issuer' => $issuer], $data)
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    private function detectIssuer($text) {
        if (stripos($text, 'Chase') !== false) return 'Chase';
        if (stripos($text, 'American Express') !== false || stripos($text, 'AMEX') !== false) return 'American Express';
        if (stripos($text, 'Citibank') !== false || stripos($text, 'Citi') !== false) return 'Citi';
        if (stripos($text, 'Wells Fargo') !== false) return 'Wells Fargo';
        if (stripos($text, 'Bank of America') !== false) return 'Bank of America';
        return 'Unknown';
    }

    private function extractData($issuer, $text) {
        $data = [
            'statement_date' => 'Not found',
            'new_balance' => 'Not found',
            'payment_due_date' => 'Not found',
            'min_payment' => 'Not found',
            'account_last_4' => 'Not found'
        ];

        // Clean up text: remove multiple spaces and normalize newlines
        $cleanText = preg_replace('/\s+/', ' ', $text);

        switch ($issuer) {
            case 'Chase':
                $data['statement_date'] = $this->match('/(?:Opening\/Closing Date|Statement Date)\s+(\d{2}\/\d{2}\/\d{2,4})(?:\s+-\s+\d{2}\/\d{2}\/\d{2,4})?/i', $text);
                $data['new_balance'] = $this->match('/New Balance\s+\$([\d,]+\.\d{2})/i', $text);
                $data['payment_due_date'] = $this->match('/Payment Due Date\s+(\d{2}\/\d{2}\/\d{2,4})/i', $text);
                $data['min_payment'] = $this->match('/Minimum Payment Due\s+\$([\d,]+\.\d{2})/i', $text);
                $data['account_last_4'] = $this->match('/Account Number:\s+(?:\d{4}\s+){3}(\d{4})/i', $text) ?: $this->match('/Account Number:.*(\d{4})/i', $text);
                break;

            case 'American Express':
                $data['statement_date'] = $this->match('/Closing Date\s+(\d{2}\/\d{2}\/\d{2,4})/i', $text);
                $data['new_balance'] = $this->match('/New Balance\s+\$([\d,]+\.\d{2})/i', $text);
                $data['payment_due_date'] = $this->match('/Please Pay By\s+(\d{2}\/\d{2}\/\d{2,4})/i', $text);
                $data['min_payment'] = $this->match('/Minimum Payment Due\s+\$([\d,]+\.\d{2})/i', $text);
                $data['account_last_4'] = $this->match('/Account Ending in-(\d{5})/i', $text);
                break;

            case 'Citi':
                $data['statement_date'] = $this->match('/(?:Statement Period|Statement Date)\s+[\d\/]+\s+-\s+(\d{2}\/\d{2}\/\d{2,4})/i', $text) ?: $this->match('/Statement Date\s+(\d{2}\/\d{2}\/\d{2,4})/i', $text);
                $data['new_balance'] = $this->match('/New Balance\s+\$([\d,]+\.\d{2})/i', $text);
                $data['payment_due_date'] = $this->match('/Payment Due Date\s+(\d{2}\/\d{2}\/\d{2,4})/i', $text);
                $data['min_payment'] = $this->match('/Minimum Payment Due\s+\$([\d,]+\.\d{2})/i', $text);
                $data['account_last_4'] = $this->match('/Account Number:.*(\d{4})/i', $text);
                break;

            case 'Wells Fargo':
                $data['statement_date'] = $this->match('/Statement Date\s+([A-Z][a-z]+ \d{1,2}, \d{4})/i', $text);
                $data['new_balance'] = $this->match('/New Balance\s+\$([\d,]+\.\d{2})/i', $text);
                $data['payment_due_date'] = $this->match('/Payment Due Date\s+(\d{2}\/\d{2}\/\d{2,4})/i', $text);
                $data['min_payment'] = $this->match('/Minimum Payment Due\s+\$([\d,]+\.\d{2})/i', $text);
                $data['account_last_4'] = $this->match('/Account Number\s+.*(\d{4})/i', $text);
                break;

            case 'Bank of America':
                $data['statement_date'] = $this->match('/Statement Date\s+(\d{2}\/\d{2}\/\d{2,4})/i', $text);
                $data['new_balance'] = $this->match('/New Balance\s+\$([\d,]+\.\d{2})/i', $text);
                $data['payment_due_date'] = $this->match('/Payment Due Date\s+(\d{2}\/\d{2}\/\d{2,4})/i', $text);
                $data['min_payment'] = $this->match('/Minimum Payment Due\s+\$([\d,]+\.\d{2})/i', $text);
                $data['account_last_4'] = $this->match('/Account Number:.*(\d{4})/i', $text);
                break;
                
            default:
                $data['statement_date'] = $this->match('/(?:Statement|Closing|Period) Date[:\s]+(\d{2}\/\d{2}\/\d{2,4}|[A-Z][a-z]+ \d{1,2}, \d{4})/i', $text);
                $data['new_balance'] = $this->match('/(?:New|Total|Current) Balance[:\s]+\$([\d,]+\.\d{2})/i', $text);
                $data['payment_due_date'] = $this->match('/(?:Payment Due|Pay By) Date[:\s]+(\d{2}\/\d{2}\/\d{2,4}|[A-Z][a-z]+ \d{1,2}, \d{4})/i', $text);
                $data['min_payment'] = $this->match('/(?:Minimum Payment|Min Payment)[:\s]+\$([\d,]+\.\d{2})/i', $text);
                $data['account_last_4'] = $this->match('/(?:Account|Ending in).*?(\d{4,5})/i', $text);
        }

        return $data;
    }

    private function match($pattern, $text, $group = 1) {
        if (preg_match($pattern, $text, $matches)) {
            $value = $matches[$group] ?? 'Not found';
            // Clean up common artifacts from PDF parsing like extra spaces or trailing dots
            return trim($value, " .");
        }
        return 'Not found';
    }
}

