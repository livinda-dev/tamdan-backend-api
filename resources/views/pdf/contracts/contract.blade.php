<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Contract</title>
    <style>
        :root {
            --primary: #060608;
            --secondary: #3d3d3d;
            --white: #fff;
        }

        * {
            margin: 0;
            padding: 0;
        }

        * {
            font-family: 'Kantumruy Pro', sans-serif;
            font-size: 26px;
            line-height: 1.7;
        }

        span {
            font-size: 22px;
            font-weight: bold;
        }

        p {
            font-size: 22px;
        }

        h1 {
            font-size: 28px;
            text-align: center;
        }

        h2 {
            font-size: 28px;
            text-align: center;
        }

    </style>
</head>
<body style="background-color: white; position: relative;">
<div >
    <header style="width: 100%; ">
        <div style="text-align: center; ">
            <h1 style=" margin-bottom: 5px;">
                ព្រះរាជាណាចក្រកម្ពុជា
            </h1>
            <h2 style=" margin-bottom: 5px;">
                ជាតិ សាសនា ព្រះមហាក្សត្រ
            </h2>
            <h2 style=" margin-bottom: 5px;">
                �������
            </h2>
        </div>
    </header>
    <main>
        <div >
            <h2 style="margin-bottom: 20px; ">
                កិច្ចសន្យាបន្ទប់ជួល
            </h2>
            <p style="margin-bottom: 20px;">

                ខ្ញុំបាទឈ្មោះ <span> {{ $owner['owner_name'] }} </span> ភេទ <span> ប្រុស </span> ថ្ងៃខែឆ្នាំកំណើត <span> ១៧-សីហា-១៩៨៨ </span>  សញ្ជាតិ  <span> ខ្មែរ </span>
                អត្តសញ្ញាណបណ្ណលេខ <span> 170419086 </span>  មានអាសយដ្ឋាន ផ្ទះលេខ <span> ១៦៨បេ </span> ផ្លូវលេខ <span> ១៣២ </span> ភូមិ <span> ៣ </span>
                ឃុំ/សង្កាត់ <span> ទឹកល្អក់ទី១ </span>ស្រុក/ខ័ណ្ឌ <span> ទួលគោក </span>ខេត្ត/ក្រុង <span> រាជធានីភ្នំពេញ </span>
                ជាម្ចាស់ផ្ទះបន្ទប់ជួលតទៅនេះហៅថា ភាគី «ក» ។

            </p>
            <p style="margin-top: 15px;">

                ខ្ញុំបាទ/នាងខ្ញុំឈ្មោះ <span> {{ $tenant['name'] }} </span> ភេទ <span> {{ $tenant['gender'] }} </span> ថ្ងៃខែឆ្នាំកំណើត <span> {{ $tenant['birthday'] }} </span> សញ្ជាតិ <span> Khmer  </span>
                អត្តសញ្ញាណបណ្ណលេខ <span> {{ $tenant['id_number'] }} </span> មានអាសយដ្ឋាន ផ្ទះលេខ <span> G100 </span> ផ្លូវលេខ <span> G100 </span> ភូមិ <span> Village </span>
                ឃុំ/សង្កាត់ <span> commune </span> ស្រុក/ខ័ណ្ឌ <span> District </span> ខេត្ត/ក្រុង <span> Phnom Penh </span>
                ជាអ្នកជួលបន្ទប់តទៅនេះហៅថា ភាគី «ខ» ។

            </p>
        </div>
    </main>
</div>
</body>
</html>


