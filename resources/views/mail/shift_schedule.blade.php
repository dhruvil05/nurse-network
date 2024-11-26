<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Shifts & Schedule</title>           
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">                 
    </head>
    <body style="margin: 0; box-sizing: border-box;">

        {{-- Shift scheduling status for show and hide data: request = 1, update = 2, cancel = 3, assign = 4, confimed = 5 --}}

        <table style="max-width: 800px; width:100%; border-collapse: collapse;background-color: #E9F6FF;">
            <tbody style="width: 100%;">
                <tr>
                    <td style="width: 100%;text-align: center;padding: 30px;"><img src="{{ asset('public/images/mail/tnn-logo.png')}}" alt=""></td>
                </tr>
                <tr>
                <td style="width: 100%;text-align: center;background: #107BBF;padding: 64px 0 0;"><h1 style="color: #FFF;font-family: Montserrat;font-size: 40px;font-weight: 700;line-height: 1;margin: 0;padding-bottom:68px;">Shifts And Schedule</h1><span style="width: calc(100% - 100px);height: 100px;background: #fff;display: inline-block;vertical-align: bottom;border-radius:16px 16px 0 0;"></span></td>
                </tr>
                <tr>
                    <td style="text-align: center;padding:0 50px 68px">
                        <table style="width:100%;border-collapse: collapse;max-width: 100%;background-color: #fff;border-radius: 0 0 16px 16px;">
                            <tbody style="width: 100%;">
                                {{-- <tr>
                                    <td style="text-align: center; padding: 0px 0px 41px;"><img style="max-width: 280px;width: 100%;" src="{{ asset('public/images/mail/generate-password-vector.png')}}" alt=""></td>
                                </tr> --}}
                                <tr>
                                    <td style="padding: 0 46px 24px;"><h2 style="color: #1A1E22;font-family: Montserrat;font-size: 24px;font-weight: 700;line-height: 1.3;margin: 0;">Hello, <b> {{ $text ?? 'User' }} </b></h2></td>
                                </tr>
                                <tr>
                                    <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Shift Date : {{ date('m/d/Y', strtotime($shift_date)) ?? '-' }}</p></td>
                                </tr>
                                @if ($update_status == 1)
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Requested nurses : {{ $no_of_nurse ?? '-' }}</p></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Requested nurse Position : {{ $position ?? '-' }}</p></td>
                                    </tr>
                                @elseif ( $update_status == 2 )
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Requested nurses : {{( $no_of_nurse - $no_of_cancel_nurse ) ?? '-' }}</p></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Canceled nurses : {{ $no_of_cancel_nurse ?? '-' }}</p></td>
                                    </tr>
                                @elseif ( $update_status == 3 )
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Cacelled By : {{$cancel_by ?? '-' }}</p></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Cancelled nurse : {{ $nurse_name ?? '-' }}</p></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Nurse Position : {{ $position ?? '-' }}</p></td>
                                    </tr>
                                @elseif ( $update_status == 5 )
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Nurse : {{ $nurse_name ?? '-' }}</p></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Nurse Position : {{ $position ?? '-' }}</p></td>
                                    </tr>
                                @elseif ( $update_status == 6 )
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Shift date : {{ $shift_date ?? '-' }}</p></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Shift type : {{ $shift_type ?? '-' }}</p></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Arrival time : {{ $arrival_time ?? '-' }}</p></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Nurse Position : {{ $position ?? '-' }}</p></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Stat Pay / Bonus Pay : {{ $pay ?? '-' }}</p></td>
                                    </tr>
                                @else
                                    <tr>
                                        <td style="padding: 0 46px 50px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;"> Requested nurses : {{ $no_of_nurse ?? '-' }}</p></td>
                                    </tr>
                                @endif
                                {{-- <tr>
                                    <td style="padding: 0 46px 50px; text-align: center;"><a href="{{ url('/')}}" style="cursor: pointer;border-radius: 6px;background: #107BBF;color: #FFF;font-family: Montserrat;font-size: 20px;font-weight: 600;line-height: 1.5;padding: 15px 38px;border: 0;outline: none;"> Visit Portal </a></td>
                                </tr> --}}
                                <tr>
                                    <td style="padding: 0 46px 76px;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 20px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;">If you encounter any issues or have any questions, please do not hesitate to contact our support team at <a href="mailto:nurses@tn-networks." style="color: #107BBF;">nurses@tn-networks.com</a></p></td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="background-color: #fff;padding: 40px 46px 45px;">
                        <table style="width:100%;border-collapse: collapse;">
                            <tbody style="width: 100%;">
                                <tr>
                                    <td style="padding: 0 0 24px;border-bottom: 1px solid #DADADA;">
                                        <table style="width:100%;border-collapse: collapse;">
                                            <tbody style="width: 100%;">
                                                <tr>
                                                    <td style="padding: 0;"><img src="{{ asset('public/images/mail/tnn-logo.png')}}" alt="" style="max-width: 240px;"></td>
                                                    <td style="text-align: right;">
                                                        <a href="#" style="height: 32px;width: 32px;display: inline-block;border: 1px solid #3F3F3F;border-radius: 50%;text-align: center;vertical-align: middle;line-height: 35px;margin-right:16px;"><img src="{{ asset('public/images/mail/facebook.png')}}" alt=""></a>
                                                        <a href="#" style="height: 32px;width: 32px;display: inline-block;border: 1px solid #3F3F3F;border-radius: 50%;text-align: center;vertical-align: middle;line-height: 35px;margin-right:16px;"><img src="{{ asset('public/images/mail/linkedin.png')}}" alt=""></a>
                                                        <a href="#" style="height: 32px;width: 32px;display: inline-block;border: 1px solid #3F3F3F;border-radius: 50%;text-align: center;vertical-align: middle;line-height: 35px;"><img src="{{ asset('public/images/mail/instagram.png')}}" alt=""></a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 24px 0 0;"><p style="color: #3F3F3F;font-family: Montserrat;font-size: 18px;font-weight: 500;line-height: 1.5;letter-spacing: 0.4px;margin: 0;">If you have any questions or concerns, we’re here to help. Contact us via our <a href="#" style="color: #107BBF;">Help Center</a></p></td>
                                </tr>
                                <tr>
                                    <td style="padding: 40px 0 0;"><p style="color: #6B6B6B;font-family: Montserrat;font-size: 14px;font-weight: 500;line-height: 1.2;text-align: center;">&copy; 2024 TNN. All rights reserved </p></td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </tbody>
        </table>
    </body>
</html>