<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f4f4f4;
            font-family: Arial, Helvetica, sans-serif
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden
        }

        .header {
            background: #4F46E5;
            padding: 25px;
            text-align: center;
            color: #fff;
            font-size: 24px;
            font-weight: bold
        }

        .content {
            padding: 30px;
            font-size: 15px;
            line-height: 1.6;
            color: #333
        }

        .btn {
            display: inline-block;
            background: #4F46E5;
            color: #fff;
            padding: 12px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px
        }

        .footer {
            text-align: center;
            font-size: 13px;
            color: #999;
            padding: 20px
        }

        .logo {
            width: 120px;
            margin-bottom: 15px
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            @if(isset($websitedata[0]->siteName))
            {{ $websitedata[0]->siteName }}
            @else
            Welcome
            @endif
        </div>

        <div class="content">

            @if(isset($websitedata[0]->logo))
            <center><img src="{{ $websitedata[0]->logo }}" class="logo"></center>
            @endif

            <p>Hello <strong>{{ $name }}</strong>,</p>

            <p>Welcome to our platform. We're excited to have you onboard.</p>

            <p>Your registered email is:</p>

            <p><strong>{{ $email }}</strong></p>

            <a href="{{ $websitedata[0]->app_url }}" class="btn">Login to Your Account</a>

            <p>Thank you for joining us.</p>

            @if(isset($websitedata[0]->address))
            <p style="margin-top:25px;color:#777;font-size:13px">{{ $websitedata[0]->address }}</p>
            @endif

        </div>

        <div class="footer">
            © {{ date('Y') }}
            @if(isset($websitedata[0]->siteName))
            {{ $websitedata[0]->siteName }}
            @else
            Our Website
            @endif
            . All rights reserved.
        </div>

    </div>

</body>

</html>