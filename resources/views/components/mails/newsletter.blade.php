<!DOCTYPE html>
<html lang="en">
    <head>
        <title>{{ $title??'Mesage from user' }}</title>
        <meta charset="UTF-8">
        <meta name="viewport"
            content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">

        <style>
            p {
                font-size: 12px;
            }

            .signature {
                font-style: italic;
                text-align: center;
            }
        </style>
    </head>
    <body>
        <img src="{{ $message->embed(public_path('logo.png')) }}" alt="Logo" width="100px" height="100px" />

        <p>{!! $mailData['message']??'' !!}</p>

        <p class="signature">
            © {{now()->year}} {{env('App_NAME')}}
        </p>
    </body>
</html>