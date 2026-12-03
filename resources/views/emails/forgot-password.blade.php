<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
</head>

<body style="font-size: 16px; font-family: Avenir, Helvetica, sans-serif; box-sizing: border-box; background-color: #f5f8fa; color: black; height: 100%; hyphens: auto; line-height: 1.4; margin: 0; -moz-hyphens: auto; -ms-word-break: break-all; width: 100% !important; -webkit-hyphens: auto; -webkit-text-size-adjust: none; word-break: break-word;">
    <style>
        @media only screen and (max-width: 600px) {
            .inner-body {
                width: 100% !important;
            }

            .footer {
                width: 100% !important;
            }
        }

        @media only screen and (max-width: 500px) {
            .button {
                width: 100% !important;
            }
        }
    </style>

    <div style="padding:50px; font-family: Avenir, Helvetica, sans-serif;">
        <div style="padding:10px 0px; font-family: Avenir, Helvetica, sans-serif;">
            Hi {{ $user->email }},
        </div>
        <div style="padding:10px 0px; font-family: Avenir, Helvetica, sans-serif;">
            <p>A password reset for your account was requested.</p>
            <p>Please click the button below to change your password.</p>
        </div>
        <div style="padding:10px 0px; font-family: Avenir, Helvetica, sans-serif;">
            <p>Note that this link is valid for 24 hours. After the time limit has expired, you will have to resubmit the request for a password reset.</p>
        </div>
        <div style="padding:10px 0px; font-family: Avenir, Helvetica, sans-serif;">
            <a href="{{ env('APP_URL'); }}/reset-password?email={{ base64_encode($user->email) }}&token={{ $user->reset_password_token }}" target="_blank" style="color: white; background-color:black; font-size:21px; padding:15px 25px; text-decoration: none;">Change Password</a>
        </div>
        <div style="padding-top:50px; font-family: Avenir, Helvetica, sans-serif; color: #74787E;">
        </div>
    </div>
</body>

</html>