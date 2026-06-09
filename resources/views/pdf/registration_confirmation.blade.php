<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Confirmation</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        /* General Reset */
        /* body {
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Sans', Arial, Helvetica, sans-serif;
            background-color: #f4f4f7;
            color: #333333;
        } */


        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', Arial, Helvetica, sans-serif;
            background-color: #f4f4f7;
            color: #333333;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        /* Email Container */
        .email-container {
            max-width: 600px;
            background-color: #ffffffff;
            margin: 40px auto;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        /* Header */
        .email-header {
            background-color: #ffffffff;
            color: #000000ff;
            text-align: center;
            padding: 25px;
        }

        .email-header h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 0.5px;
        }

        /* Content */
        .email-body {
            padding: 30px;
            font-size: 16px;
            line-height: 1.6;
        }

        .email-body h2 {
            font-size: 18px;
            color: #2563eb;
            margin-bottom: 10px;
        }

        .email-body p {
            margin: 5px 0;
        }

        /* Info Box */
        .info-box {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }

        .info-box table {
            width: 100%;
        }

        .info-box td {
            padding: 5px 0;
        }

        .info-box strong {
            color: #111827;
        }

        /* Button */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #2563eb;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 15px;
        }

        .btn:hover {
            background-color: #1e40af;
        }

        /* Footer */
        .email-footer {
            background-color: #f3f4f6;
            text-align: center;
            padding: 15px;
            font-size: 12px;
            color: #6b7280;
        }

        .email-footer a {
            color: #2563eb;
            text-decoration: none;
        }

        @media only screen and (max-width: 600px) {
            .email-body {
                padding: 20px;
            }

            .email-header h1 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="email-container">
        <!-- Header -->

        <div class="email-header">
            <a href="https://bagmembers.org/" style="color:black; text-decoration:none;" alt="Logo">
                <img src="data:image/png;base64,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zjvzjUajyDm3AAAsX77c3d3dXdXT09MeDAbPXLx4cdRoNCYYYzlLlizxr1y5UnU4HCZRFE0AABaLJcA5dz/77LNWAJA0TdNGjRq1g3Nu83g804b3wn8fTppAABhpsVhCTz755HMA0ElEFR6Pp9Lv909yu927a2tre3w+3zSv1zvN5XIdqKqq+tRkMnnef//9HxoMhoYNGza8j4h1zz333PxoNGoPhUKBw4cPT9ISmmPt2rWnEdEom812bNGiRa9KkqQ9/PDD+cFgsLynp6forrvuGg0A8Nlnn42LRqOuu+++e2IwGNzFORfffffd71ssln2Kokitra0FFovlTc7559md15HaiPTVKjwcTnAifTB27Njh+/GPf3z05ZdfnpKbm1u3atWqT6666qpAOBxmeXl53vLycuMFF1zw7kcffdSwadOmL1566SV1z549jbNnzz6em5srT506dcRZZ511OBAIhIqKinrtdrvT5/NFL5hxwavt7e0y5zw3Nzf342uuuSawb9++gKZpDqvV2vXqq6/+devWrT5N0yoikYhNEISDBQUFjUVFRcXRaFR1Op2e++6774Asy22TJk2KzJo1q/POO+/cl91/AICzL57hPtzeuFDlinwiJCLoexPtsuXzrn3HnoO/h8C9e/dKb7zxxvxgMAihUGjChRdeGPF4PO5AIHCeJEmxcDj8rWAwuP+hhx5Kb5ZevHixlEgk5sRiMamlpWWqx+MRVVU1tra2XijLMra3t59uMBha6+vr54RCoVgoFDozGAy27t2795Lu7m5RVdUJ06ZN63juuefKg8HgObFYLN7R0XH+unXrdowbN25cR0fHXEEQjn/wwQcdCxcu1MrKyhY3NDQYP/744yH33egE1i9UeeKECAQAwCwCT1qFH3300TJJkqTHHnvstcLCwl1NTU1TVVWtNxqNvKenp6qysvKt7MVeRVFGKIqSu27dureuvfba56+88spDoVCokzFm9Hq95TNnznymvr7+NFEUWzZu3Pi63+/3f/jhh2WaprWFQqF8RVE0AICurq5z29vbtz/22GNvXXrppa/U1taKdrt9r9vt/ry9vX0fImp33HFHRW5ubthoNBYvWLBgmMnXrxdIp5Y8MnHSBAqCkIjH41YiwnA47BAEQTGbzRIRqYIgNGia1rVy5coBhttsNsc459IHH3xg37p16yV/+tOfLi4oKBA55112u31Pa2vrSMaYATG9qd/IOU8AADDGzIlEwg4AXYwxxel0uu66667Jf/3rXxfs27fPWVxcjIwxSZZlCQCgo6PjgnA4rAQCgXxN06Zm9iMFZmSECF9rZw0Ot7no6+LBBx9s5py33HjjjdeEQqHxVVVV72maVqUoirWkpKRj2bJl6dw245l2WZaPbNq0aZ4oimphYeGnsVisFBFtiUTCdeTIke+43e79qqqarr/++h85HI7YZZdd1sgYq8jPzz8ky/Lh5ubmH5SXl79jMBjO7uvrG2uxWPZOmzat79ixY7N6enpG5uTkfGvt2rWlmqaNqqqqeslqte4movOJaNCynyAIxAAw+9u+r4MTp34YrF27Nn/SpEnBWbNmxdavX2+VJEkoLCzkl19+eTC7bAo1NTV5JpMpet1114U3b95sMRqNot/vFzjnsSVLlkSISHj44Ydzb7zxxi4AgI0bNzoFQVCuu+668Nq1a+3Lli0L1NTUmGOxmGXZsmXdoH+q5ojH4wQA4PV64zk5OXJpaWnEZrNha2urcd68eaHsmfE5v7l23icNh7Yq8YTQ/w3plwMlBiUZm8xP8LH/faj9W63z+nW/29oZ6Z2N+vc+JwYDg7Kc0kf2r399CZwsgcvXr3Af8jRWqUzfh4V8aCUgnsDMBXMxQ4mQMRpqMZ04R/1eJrI3HmU/p2Zdyy6fhKrfifoDI7pCviW9EW+1oml6ijbkG/RDJ4pANsgwpbzqyjf+bcvz/de/JmbdcuXioz1N6xVN46nlq+Te6AHo/w+bBqWQw+PES54cEICI5LimAHD+pQtJA4AaCKIEbkvh648uunv+eeedF4WTJfBb1196y5FQyxpN1dLfhZ5oRSfDTXbd2XVkc55dPhPpISVIkpddWz/6hx/BIIiQb87ZPnf6ZYv+fYG+9ABf0daw+N6tP/yXw93HV3HO46hvz88u8r8CBIiMAExGY7Pd7nhxxcXXb5ozZ86A6OKk3vzQoUOGz1pbrQWy/N+SoH9TEBZFdJtM/Mwzz/Rn3zuFUziFUziFUziFfzb+P62w8GObGS6bAAAAAElFTkSuQmCC" />
            </a>
            <div>
                <h1 style="margin: 0;">Count Trust</h1>
                <br>
                <h3 style="margin: 0; color: #2563eb;">REGISTRATION CONFIRMATION</h3>
            </div>

        </div>

        <!-- Body -->
        <div class="email-body">
            <h2>Hi {{ $voter->first_name }} {{ $voter->last_name }},</h2>

            <p> Thank you for registering and completing your payment. Your registration
                is now confirmed</p>
            <!-- <p>Thank you for completing your registration with <strong>{{ config('app.name') }}</strong>. Your details have been successfully recorded and are now pending verification.</p> -->

            <div class="info-box">
                <table>
                    <tr>
                        <td><strong>Registration Code:</strong></td>
                        <td>{{ $voter->code }}</td>
                    </tr>
                    <tr>
                        <td><strong>Membership Type:</strong></td>
                        <td>{{ $voter->membershipType->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Voter ID:</strong></td>
                        <td>{{ $voter->voter_id_generated ?? 'N/A' }}</td>
                    </tr>
                    {{-- <tr>
                        <td><strong>Payment Receipt Number:</strong></td>
                        <td>{{ $voter->payment_receipt_number ?? 'N/A' }}</td>
                    </tr> --}}
                </table>
            </div>



            <p>If you have any questions, reply to this email or contact our support team at
                <a href="mailto:baggeorgiausa@gmail.com">baggeorgiausa@gmail.com</a>.
            </p>

        </div>

        <!-- Footer -->
        <div class="email-footer" style="text-align:center; font-size:12px; color:#6b7280; margin-top:20px;">
            <p>Generated by <a href="https://bagmembers.org" style="color:#2563eb; text-decoration:none;"></a></p>
            <p>
                &copy; {{ date('Y') }}
                <a href="https://bagmembers.org" style="color:#2563eb; text-decoration:none;">
                    <img style="height:20px; vertical-align:middle; margin-right:5px;" src="data:image/png;base64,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" />
                    <!-- <img src="https://bagmembers.org/images/zhb_logo.png" alt="ZHB Solutions Logo" style="height:20px; vertical-align:middle; margin-right:5px;"> -->
                </a>. All rights reserved.
            </p>
        </div>



    </div>
</body>

</html>