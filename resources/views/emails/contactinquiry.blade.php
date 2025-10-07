<!DOCTYPE html>
<html>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">

    <center>
        <table style="max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">

            <!-- Header with logo -->
            <tr>
                <td style="text-align: center; padding: 20px; background-color: #f8f8f8ff;">
                    <img src="https://getdemo.in/egate_overseas/Front/assets/images/logo.jpg" alt="Logo" style="width: 200px; height: 85px;">
                </td>
            </tr>

            <!-- Title -->
            <tr>
                <td style="text-align: center; background-color: #17469e; color: #ffffffff; padding: 12px 20px; font-size: 20px; font-weight: bold; text-transform: uppercase;">
                     Contact Inquiry
                </td>
            </tr>

            <!-- Info Table -->
            <tr>
                <td style="padding: 20px;">
                    <table width="100%" style="border-collapse: collapse;">

                        <tr>
                            <td style="padding: 10px; font-weight: bold; color: #555; width: 35%; border-bottom: 1px solid #e0e0e0;">Name:</td>
                            <td style="padding: 10px; color: #333; border-bottom: 1px solid #e0e0e0;">{{ $data['name'] }}</td>
                        </tr>

                        <tr>
                            <td style="padding: 10px; font-weight: bold; color: #555; border-bottom: 1px solid #e0e0e0;">Mobile:</td>
                            <td style="padding: 10px; color: #333; border-bottom: 1px solid #e0e0e0;">{{ $data['phone'] }}</td>
                        </tr>

                        <tr>
                            <td style="padding: 10px; font-weight: bold; color: #555; border-bottom: 1px solid #e0e0e0;">Email:</td>
                            <td style="padding: 10px; color: #333; border-bottom: 1px solid #e0e0e0;">{{ $data['email'] }}</td>
                        </tr>

                        <tr>
                            <td style="padding: 10px; font-weight: bold; color: #555; border-bottom: 1px solid #e0e0e0;">Message:</td>
                            <td style="padding: 10px; color: #333; border-bottom: 1px solid #e0e0e0;">{!! nl2br(e($data['message'])) !!}</td>
                        </tr>

                        <tr>
                            <td style="padding: 10px; font-weight: bold; color: #555;">Date & Time:</td>
                            <td style="padding: 10px; color: #333;">{{ now()->format('d-m-Y h:i A') }}</td>
                        </tr>

                    </table>
                </td>
            </tr>

            <!-- Footer -->
            <tr>
                <td style="text-align: center; padding: 15px; background-color: #f4f4f4; color: #888; font-size: 12px;">
                    © EGATE Overseas | This is an automated message
                </td>
            </tr>

        </table>
    </center>

</body>
</html>
