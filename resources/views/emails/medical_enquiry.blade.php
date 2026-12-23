<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Medical Enquiry</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.5; margin: 0; padding: 20px; background-color: #f4f6f9;">
    <div style="max-width: 640px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e0e0e0; border-radius: 6px; overflow: hidden;">
        <div style="background-color: #0b4f6c; color: #ffffff; padding: 18px 24px;">
            <h2 style="margin: 0; font-size: 20px;">New Medical Enquiry Submitted</h2>
            <p style="margin: 4px 0 0; font-size: 13px; color: #dcebf2;">UKI Pharma &amp; Medical Devices Limited</p>
        </div>

        <div style="padding: 24px;">
            <p style="margin-top: 0;">A new medical enquiry has been submitted from the website. Details are below:</p>

            <table style="width: 100%; border-collapse: collapse; margin-top: 16px;">
                <tr>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5; background-color: #f9fafb; font-weight: bold; width: 38%;">First Name</td>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5;">{{ $enquiry->fname }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5; background-color: #f9fafb; font-weight: bold;">Last Name</td>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5;">{{ $enquiry->lname }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5; background-color: #f9fafb; font-weight: bold;">Email</td>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5;">{{ $enquiry->email }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5; background-color: #f9fafb; font-weight: bold;">Phone</td>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5;">{{ $enquiry->contact }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5; background-color: #f9fafb; font-weight: bold;">Consumer/User or Reporting on behalf of someone</td>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5;">{{ $enquiry->consumer }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5; background-color: #f9fafb; font-weight: bold;">Name Of The Product</td>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5;">{{ $enquiry->product }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5; background-color: #f9fafb; font-weight: bold;">Batch Number / Expiry Date</td>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5;">{{ $enquiry->batch }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5; background-color: #f9fafb; font-weight: bold; vertical-align: top;">Details of Specific Concern</td>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5;">{!! nl2br(e($enquiry->message)) !!}</td>
                </tr>
                <tr>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5; background-color: #f9fafb; font-weight: bold;">Submitted At</td>
                    <td style="padding: 10px 12px; border: 1px solid #e5e5e5;">{{ optional($enquiry->created_at)->format('d-m-Y H:i:s') }}</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
