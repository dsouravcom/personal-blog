<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $heading }}</title>
    <style>
        @media only screen and (max-width: 480px) {
            .outer { padding: 12px 6px !important; }
            .inset { padding-left: 20px !important; padding-right: 20px !important; }
            .headline { font-size: 32px !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f6f3ea; color:#20231d; font-family:Arial,Helvetica,sans-serif;">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; mso-hide:all;">{{ $preview }}</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f6f3ea">
        <tr><td class="outer" align="center" style="padding:32px 12px;">
            <!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"><tr><td><![endif]-->
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#fcfaf4" style="width:100%; max-width:600px; border:1px solid #c8c6b9; text-align:left;">
                <tr>
                    <td class="inset" style="padding:20px 32px; border-top:4px solid #ff643b; border-bottom:1px solid #c8c6b9;">
                        <a href="{{ route('blog.index') }}" style="color:#20231d; font:bold 21px Arial,Helvetica,sans-serif; text-decoration:none;">
                            <img src="{{ asset('images/mail-portrait.png') }}" width="32" height="32" alt="" style="vertical-align:middle; border:0; border-radius:50%;">
                            sourav<span style="color:#af371b;">.dev</span>
                        </a>
                    </td>
                </tr>
                <tr>
                    <td class="inset" style="padding:30px 32px 36px; overflow-wrap:anywhere;">
                        <p style="margin:0 0 12px; color:#53574d; font:12px/18px 'Courier New',monospace; letter-spacing:1px; text-transform:uppercase;">{{ $label }}</p>
                        <h1 class="headline" style="margin:0 0 20px; font:bold 38px/1.12 'Arial Narrow',Arial,Helvetica,sans-serif; letter-spacing:-1px; color:#20231d;">{{ $heading }}</h1>
                        @yield('body')
                        @isset($actionUrl)
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-top:24px;">
                                <tr><td bgcolor="#ff643b" style="border-radius:5px; mso-padding-alt:13px 20px;">
                                    <a href="{{ $actionUrl }}" style="display:inline-block; padding:13px 20px; color:#201c16; font:bold 15px/20px Arial,Helvetica,sans-serif; text-decoration:none;">{{ $actionLabel }} &rarr;</a>
                                </td></tr>
                            </table>
                        @endisset
                    </td>
                </tr>
                <tr>
                    <td class="inset" bgcolor="#20231d" style="padding:22px 32px; color:#f6f3ea;">
                        <a href="{{ route('blog.index') }}" style="color:#f6f3ea; font:bold 22px Arial,Helvetica,sans-serif; text-decoration:none;">Field Notes<span style="color:#ff643b;">.</span></a>
                        <p style="margin:6px 0 0; color:#d7d8ca; font:13px/20px Arial,Helvetica,sans-serif;">{{ config('site.author.name') }}’s engineering journal</p>
                        @isset($subscriber)
                            <p style="margin:14px 0 0; color:#d7d8ca; font:13px/20px Arial,Helvetica,sans-serif;">
                                You subscribed with {{ $subscriber->email }}.
                                <a href="{{ URL::signedRoute('blog.unsubscribe', ['subscriber' => $subscriber->id]) }}" style="color:#f6f3ea; text-decoration:underline;">Unsubscribe</a>
                            </p>
                        @endisset
                    </td>
                </tr>
            </table>
            <!--[if mso]></td></tr></table><![endif]-->
        </td></tr>
    </table>
</body>
</html>
