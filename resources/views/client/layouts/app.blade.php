<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Tech Pulse Blog')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>

        *{
            box-sizing: border-box;
        }

        body{
            margin: 0;
            background: #e5e7eb;
            font-family: Arial, sans-serif;
        }

        .site{
            width: 100%;
            min-height: 100vh;
            background: #f5f5f5;
            display: flex;
            flex-direction: column;
        }

        /*
        |--------------------------------------------------------------------------
        | HEADER
        |--------------------------------------------------------------------------
        */

        .main-header{
            width: 100%;
            background: #050505;
            color: white;
        }

        .header-inner{
            max-width: 1400px;
            margin: 0 auto;
            height: 60px;
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo{
            font-size: 22px;
            font-weight: bold;
        }

        .logo a{
            color: white;
            text-decoration: none;
        }

        .logo a:hover{
            color: #7c3aed;
        }

        .search-box input{
            width: 280px;
            height: 34px;
            border-radius: 30px;
            border: none;
            padding: 0 15px;
            outline: none;
        }

        .user-area{
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-area a{
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .user-icon{
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #e5e5e5;
            color: black;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /*
        |--------------------------------------------------------------------------
        | MENU
        |--------------------------------------------------------------------------
        */

        .home-menu-wrap{
            width: 100%;
            padding: 25px 0;
            background: #f5f5f5;
        }

        .home-menu{
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 28px;
        }

        .home-menu a,
        .home-dropdown button{
            background: black;
            color: white;
            border: none;
            padding: 10px 24px;
            font-size: 17px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
        }

        .home-menu a:hover,
        .home-menu a.active,
        .home-dropdown button:hover{
            outline: 3px solid #7c3aed;
        }

        /*
        |--------------------------------------------------------------------------
        | DROPDOWN
        |--------------------------------------------------------------------------
        */

        .home-dropdown{
            position: relative;
        }

        .home-dropdown-content{
            display: none;
            position: absolute;
            top: 48px;
            left: 0;
            background: white;
            min-width: 190px;
            z-index: 999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }

        .home-dropdown-content a{
            display: block;
            background: white;
            color: black;
            padding: 12px 16px;
            font-size: 15px;
            text-decoration: none;
        }

        .home-dropdown-content a:hover{
            background: black;
            color: white;
            outline: none;
        }

        .home-dropdown:hover .home-dropdown-content{
            display: block;
        }

        /*
        |--------------------------------------------------------------------------
        | BANNER
        |--------------------------------------------------------------------------
        */

        .banner{
            max-width: 1200px;
            width: calc(100% - 80px);
            height: 420px;
            margin: 0 auto 35px auto;
            border-radius: 18px;
            overflow: hidden;
            background: #111;
            box-shadow: 0 8px 24px rgba(0,0,0,0.18);
        }

        .banner img{
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /*
        |--------------------------------------------------------------------------
        | CONTENT
        |--------------------------------------------------------------------------
        */

        .content{
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            padding: 0 40px 40px;
            flex: 1;
        }

        .section-title{
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 25px;
            border-bottom: 2px solid #ddd;
            padding-bottom: 12px;
        }

        /*
        |--------------------------------------------------------------------------
        | POSTS
        |--------------------------------------------------------------------------
        */

        .post-item{
            display: flex;
            gap: 24px;
            background: white;
            margin-bottom: 30px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .post-item:hover{
            transform: translateY(-4px);
        }

        .post-item img{
            width: 320px;
            height: 190px;
            object-fit: cover;
            border-radius: 6px;
        }

        .post-info{
            flex: 1;
        }

        .post-item h3{
            margin: 0 0 10px;
            font-size: 28px;
        }

        .post-item h3 a{
            text-decoration: none;
            color: black;
        }

        .post-item h3 a:hover{
            color: #2563eb;
        }

        .post-meta{
            margin: 8px 0 12px;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            color: #777;
            font-size: 14px;
        }

        .post-item p{
            font-size: 16px;
            line-height: 1.8;
            color: #444;
            margin: 0;
        }

        /*
        |--------------------------------------------------------------------------
        | DETAIL
        |--------------------------------------------------------------------------
        */

        .detail-content{
            background: white;
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .detail-title{
            font-size: 42px;
            margin-bottom: 15px;
        }

        .detail-meta{
            color: #777;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .detail-content img{
            width: 100%;
            margin: 20px 0;
            border-radius: 8px;
        }

        .post-content{
            font-size: 17px;
            line-height: 2;
            color: #333;
        }

        /*
        |--------------------------------------------------------------------------
        | COMMENTS
        |--------------------------------------------------------------------------
        */

        .comment-section{
            background: white;
            margin-top: 35px;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .comment-title{
            font-size: 24px;
            margin-bottom: 22px;
        }

        .comment-list{
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .comment-card{
            display: flex;
            gap: 16px;
            padding: 18px 0;
            border-bottom: 1px solid #eee;
            background: white;
        }

        .comment-avatar{
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #e5e7eb;
            color: #111;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            flex-shrink: 0;
        }

        .comment-body{
            flex: 1;
        }

        .comment-header{
            margin-bottom: 6px;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .comment-text{
            margin: 0;
            font-size: 15px;
            line-height: 1.7;
            color: #333;
        }

        .comment-time{
            font-size: 13px;
            color: #777;
        }

        .login-comment a{
            color: #2563eb;
            font-weight: bold;
        }

        .no-comment{
            color: #777;
        }

        /*
        |--------------------------------------------------------------------------
        | FORM
        |--------------------------------------------------------------------------
        */

        .form-control{
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            font-size: 15px;
            border-radius: 8px;
        }

        .btn-black{
            background: black;
            color: white;
            border: none;
            padding: 12px 24px;
            cursor: pointer;
            font-size: 15px;
            border-radius: 8px;
        }

        /*
        |--------------------------------------------------------------------------
        | FOOTER
        |--------------------------------------------------------------------------
        */

        .footer{
            background: black;
            color: #ccc;
            padding: 22px 40px;
            display: flex;
            justify-content: space-between;
            margin-top: auto;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

        @media(max-width: 992px){

            .banner{
                width: calc(100% - 40px);
                height: 320px;
            }

            .post-item{
                flex-direction: column;
            }

            .post-item img{
                width: 100%;
                height: 240px;
            }

            .content{
                padding: 0 20px 30px;
            }

            .detail-title{
                font-size: 30px;
            }

        }

        @media(max-width: 768px){

            .header-inner{
                flex-direction: column;
                height: auto;
                padding: 15px;
                gap: 12px;
            }

            .search-box input{
                width: 100%;
            }

            .home-menu{
                flex-wrap: wrap;
                gap: 12px;
            }

            .home-menu a,
            .home-dropdown button{
                font-size: 14px;
                padding: 8px 18px;
            }

            .banner{
                width: calc(100% - 24px);
                height: 230px;
                border-radius: 10px;
                margin-bottom: 25px;
            }

            .comment-card{
                gap: 12px;
            }

            .comment-avatar{
                width: 42px;
                height: 42px;
            }

            .footer{
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

        }

    </style>
</head>

<body>

<div class="site">

    @include('client.layouts.partials.header')

    @yield('content')

    @include('client.layouts.partials.footer')

</div>

</body>
</html>