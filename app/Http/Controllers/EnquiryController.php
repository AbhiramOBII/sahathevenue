<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EnquiryController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'event_type' => 'required|string|max:100',
            'email'      => 'required|email|max:255',
            'phone'      => 'nullable|string|max:20',
            'event_date' => 'nullable|date',
            'message'    => 'nullable|string|max:3000',
        ]);

        $apiKey   = env('ZEPTO_API_KEY');
        $fromAddr = env('ZEPTO_FROM_ADDRESS', 'noreply@sahathevenue.com');
        $toAddr   = env('ZEPTO_TO_ADDRESS',   'shridevipatil.mg@gmail.com');
        $toName   = env('ZEPTO_TO_NAME',      'Shridevi Patil');

        $eventDate = !empty($data['event_date'])
            ? date('d M Y', strtotime($data['event_date']))
            : '—';

        $htmlBody = "
        <div style=\"font-family:'Segoe UI',Arial,sans-serif;background:#f9f7f4;padding:40px 0;\">
          <div style=\"max-width:600px;margin:0 auto;background:#ffffff;border-top:4px solid #C9A66B;\">

            <div style=\"background:#111111;padding:32px 40px;text-align:center;\">
              <p style=\"font-size:11px;letter-spacing:4px;text-transform:uppercase;color:#C9A66B;margin:0 0 8px;\">
                New Enquiry
              </p>
              <h1 style=\"font-family:Georgia,serif;font-size:28px;color:#D6C6B8;margin:0;font-weight:400;\">
                SAHA
              </h1>
            </div>

            <div style=\"padding:40px;\">
              <h2 style=\"font-family:Georgia,serif;font-size:20px;color:#111111;margin:0 0 28px;font-weight:400;\">
                A new venue enquiry has been submitted.
              </h2>

              <table style=\"width:100%;border-collapse:collapse;\">
                <tr style=\"border-bottom:1px solid #f0ebe3;\">
                  <td style=\"padding:14px 0;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#C9A66B;width:160px;\">Name</td>
                  <td style=\"padding:14px 0;font-size:15px;color:#333333;\">{$data['name']}</td>
                </tr>
                <tr style=\"border-bottom:1px solid #f0ebe3;\">
                  <td style=\"padding:14px 0;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#C9A66B;\">Event Type</td>
                  <td style=\"padding:14px 0;font-size:15px;color:#333333;\">{$data['event_type']}</td>
                </tr>
                <tr style=\"border-bottom:1px solid #f0ebe3;\">
                  <td style=\"padding:14px 0;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#C9A66B;\">Email</td>
                  <td style=\"padding:14px 0;font-size:15px;\"><a href=\"mailto:{$data['email']}\" style=\"color:#C9A66B;\">{$data['email']}</a></td>
                </tr>
                <tr style=\"border-bottom:1px solid #f0ebe3;\">
                  <td style=\"padding:14px 0;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#C9A66B;\">Phone</td>
                  <td style=\"padding:14px 0;font-size:15px;color:#333333;\">" . ($data['phone'] ?: '—') . "</td>
                </tr>
                <tr style=\"border-bottom:1px solid #f0ebe3;\">
                  <td style=\"padding:14px 0;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#C9A66B;\">Event Date</td>
                  <td style=\"padding:14px 0;font-size:15px;color:#333333;\">{$eventDate}</td>
                </tr>
                <tr>
                  <td style=\"padding:14px 0;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#C9A66B;vertical-align:top;\">Message</td>
                  <td style=\"padding:14px 0;font-size:15px;color:#333333;line-height:1.7;\">" . nl2br(e($data['message'] ?? '—')) . "</td>
                </tr>
              </table>

              <div style=\"margin-top:32px;padding:20px;background:#f9f7f4;border-left:3px solid #C9A66B;\">
                <p style=\"margin:0;font-size:12px;color:#888888;line-height:1.6;\">
                  This enquiry was submitted via the SAHA website contact form.<br>
                  Reply directly to <a href=\"mailto:{$data['email']}\" style=\"color:#C9A66B;\">{$data['email']}</a> to follow up.
                </p>
              </div>
            </div>

            <div style=\"background:#111111;padding:20px 40px;text-align:center;\">
              <p style=\"margin:0;font-size:11px;color:rgba(255,255,255,0.3);letter-spacing:1px;\">
                &copy; " . date('Y') . " SAHA — The Art of Extraordinary Events
              </p>
            </div>
          </div>
        </div>";

        $payload = [
            'from' => ['address' => $fromAddr],
            'to'   => [[
                'email_address' => [
                    'address' => $toAddr,
                    'name'    => $toName,
                ],
            ]],
            'reply_to' => [[
                'address' => $data['email'],
                'name'    => $data['name'],
            ]],
            'subject'  => 'New Venue Enquiry — ' . $data['name'] . ' (' . $data['event_type'] . ')',
            'htmlbody' => $htmlBody,
        ];

        $ch = curl_init('https://api.zeptomail.in/v1.1/email');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Zoho-enczapikey ' . $apiKey,
            ],
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_TIMEOUT        => 15,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($curlErr || $httpCode >= 400) {
            Log::error('ZeptoMail error', [
                'http_code' => $httpCode,
                'curl_error'=> $curlErr,
                'response'  => $response,
            ]);
            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong sending your enquiry. Please try again or contact us directly.');
        }

        return redirect()->back()
            ->with('success', 'Thank you, ' . $data['name'] . '! Your enquiry has been received. We will reach out within 24 hours.');
    }
}
