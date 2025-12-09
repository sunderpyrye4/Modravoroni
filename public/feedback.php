<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
  
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width" />
    <title>Modravoroni - Your request has been accepted!</title>
    <meta property="og:title" content="Modravoroni - Your request has been accepted!" />
    <meta property="og:image" content="logo-icon.png" />
    
    <meta property="og:description" content="Modravoroni - Your request has been accepted!" />
    <meta name="description" content="Modravoroni - Your request has been accepted!" />
    <meta name="twitter:title" content="Modravoroni - Your request has been accepted!">
    <meta name="twitter:image:src" content="logo-icon.png"/>

    <script src="resource-dir/js/jquery-3.7.1.min.js"></script>
    <script src="resource-dir/js/bootstrap.js"></script>


    <link rel="stylesheet" href="resource-dir/css/bootstrap.css" />
    <link rel="stylesheet" href="resource-dir/css/bootstrap-icons.css" />
    

    <link rel="shortcut icon" href="logo-icon.png" type="image/x-icon" />
 
    <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Calistoga&display=swap" rel="stylesheet" />
    <style>

      body{
        direction: ltr;
        font-family: 'Comic Neue', sans-serif !important;
        font-size: 15px;
        margin: 0;
        padding: 0px;
      }

      h1, h2, h3, h4{
        margin: 0;
      }

      button span{
        font-size:  inherit;
        line-height: 1.2;
      }
      .content-block {
        word-break: break-all;
        padding: 104px 0;
    }

    .content-block li {
      list-style: disc;
      margin: 0 17px;
      padding:  7px 0;
    }
    .content-block p {
      padding:  7px 0;
    }
      p{
        font-size:  inherit;
        margin-bottom: 17px;
      }

      a{
        text-decoration: none;
        font-size:  inherit;
      }

      img{
        width: 100%;
        display: block;
      }

      li{
        list-style: none;
      }

      ul{
        padding: 0;
        margin: 0;
      }

      .map-box iframe{
        height: 100%;
      }

      .section{
        padding-top: 67px;
        padding-bottom: 67px;
      }

      .title{
        text-align: center;
        font-size: 29px;
        font-weight: 500;
        line-height: 1.2;
        margin-bottom: 23px;
      }

      .text{
        font-size:  16px;
        font-weight: 500;
        text-align: center;
        line-height: 1.2;
        margin-bottom: 17px;
      }

      .logo{
         display: flex;
         gap: 15px;
         align-items: center;
      }

      .logo img{
         max-width: 45px;
      }

      .logo h2{
        margin: 0;
        font-size: 21px;
      }

      .collapse button{
          padding: 15px;
      }

      .navbar-toggler {
        background-image: linear-gradient(to bottom, #160651, #002d71, #004d8a, #006d9b, #228ca8);
      }

      .navbar-toggler:focus,
      .navbar-toggler:hover {
        box-shadow: none;
      }

      .bi-justify{
        transition: fill 300ms cubic-bezier(0.075, 0.82, 0.165, 1);
      }

      .bi-justify:hover,
      .bi-justify:focus{
        fill: #2150b4;
      }

      .navbar{
          padding-top: calc((100px - 60px) / 2);
          padding-bottom: calc((100px - 60px) / 2);
      }

      .navbar-toggler:active{
        outline: none;
      }

      .navbar-nav{
          gap: 15px;
          display: flex;
          justify-content: center;
          align-items: center;
      }

      .nav-link {
          text-transform: capitalize;
          padding-left: 15px;
          padding-right: 15px;
          transition: box-shadow 1000ms cubic-bezier(0.075, 0.82, 0.165, 1),  color 300ms cubic-bezier(0.075, 0.82, 0.165, 1);
      }

      .nav-link:hover,
      .nav-link:focus{
        box-shadow: 0px 50px 100px -20px rgba(50, 50, 93, 0.15), 0px 30px 60px -30px rgba(0, 0, 0, 0.2), inset 0px -2px 6px 0px rgba(10, 37, 64, 0.25);
        color: #2150b4;
      }

      .button-1 {
          align-items: center;
          background-color: #FFFFFF;
          border: 1px solid rgba(0, 0, 0, 0.1);
          border-radius: .25rem;
          box-shadow: rgba(0, 0, 0, 0.02) 0 1px 3px 0;
          box-sizing: border-box;
          color: rgba(0, 0, 0, 0.85);
          cursor: pointer;
          display: inline-flex;
          font-family: system-ui,-apple-system,system-ui,"Helvetica Neue",Helvetica,Arial,sans-serif;
          font-size: 16px;
          font-weight: 500;
          justify-content: center;
          line-height: 1.25;
          margin: 0;
          min-height: 3rem;
          padding: calc(.875rem - 1px) calc(1.5rem - 1px);
          position: relative;
          text-decoration: none;
          transition: all 250ms;
          user-select: none;
          -webkit-user-select: none;
          touch-action: manipulation;
          vertical-align: baseline;
          width: auto;
      }

      .button-1:hover,
      .button-1:focus {
          border-color: rgba(0, 0, 0, 0.15);
          box-shadow: rgba(0, 0, 0, 0.1) 0 4px 12px;
          color: rgba(0, 0, 0, 0.65);
      }

      .button-1:hover {
          transform: translateY(-1px);
      }

      .button-1:active {
          background-color: #F0F0F1;
          border-color: rgba(0, 0, 0, 0.15);
          box-shadow: rgba(0, 0, 0, 0.06) 0 2px 4px;
          color: rgba(0, 0, 0, 0.65);
          transform: translateY(0);
      }

      .button-2 {
          background: #FF4742;
          border: 1px solid #FF4742;
          border-radius: 6px;
          box-shadow: rgba(0, 0, 0, 0.1) 1px 2px 4px;
          box-sizing: border-box;
          color: #FFFFFF;
          cursor: pointer;
          display: inline-block;
          font-family: nunito,roboto,proxima-nova,"proximasans-serif";
          font-size: 16px;
          font-weight: 500;
          line-height: 16px;
          min-height: 40px;
          outline: 0;
          padding: 12px 14px;
          text-align: center;
          text-rendering: geometricprecision;
          text-transform: none;
          user-select: none;
          -webkit-user-select: none;
          touch-action: manipulation;
          vertical-align: middle;
      }

      .button-2:hover,
      .button-2:active {
          background-color: initial;
          background-position: 0 0;
          color: #FF4742;
      }

      .button-2:active {
          opacity: .5;
      }

      .button-3 {
          background-color: #c2fbd7;
          border-radius: 100px;
           box-shadow: rgba(44, 187, 99, .2) 0 -25px 18px -14px inset,rgba(44, 187, 99, .15) 0 1px 2px,rgba(44, 187, 99, .15) 0 2px 4px,rgba(44, 187, 99, .15) 0 4px 8px,rgba(44, 187, 99, .15) 0 8px 16px,rgba(44, 187, 99, .15) 0 16px 32px;
          color: green;
          cursor: pointer;
          display: inline-block;
          font-family: CerebriSans-Regular,-apple-ssystem-ui,Roboto,sans-serif;
          padding: 7px 20px;
          text-align: center;
          text-decoration: none;
          transition: all 250ms;
          border: 0;
          font-size: 16px;
          user-select: none;
          -webkit-user-select: none;
          touch-action: manipulation;
      }

      .button-3:hover {
          box-shadow: rgba(44,187,99,.35) 0 -25px 18px -14px inset,rgba(44,187,99,.25) 0 1px 2px,rgba(44,187,99,.25) 0 2px 4px,rgba(44,187,99,.25) 0 4px 8px,rgba(44,187,99,.25) 0 8px 16px,rgba(44,187,99,.25) 0 16px 32px;
          transform: scale(1.05) rotate(-1deg);
      }

      .button-4 {
          background-image: linear-gradient(-180deg, #37AEE2 0%, #1E96C8 100%);
          border-radius: .5rem;
          box-sizing: border-box;
          color: #FFFFFF;
          display: flex;
          font-size: 16px;
          justify-content: center;
          padding: 1rem 1.75rem;
          text-decoration: none;
          border: 0;
          cursor: pointer;
          user-select: none;
          -webkit-user-select: none;
          touch-action: manipulation;
       }

      .button-4:hover {
          background-image: linear-gradient(-180deg, #1D95C9 0%, #17759C 100%);
      }

      @media (min-width: 768px) {
          .button-4 {
              padding: 1rem 2rem;
          }
      }

      .button-5 {
          align-self: center;
          background-color: #fff;
          background-image: none;
          background-position: 0 90%;
          background-repeat: repeat no-repeat;
          background-size: 4px 3px;
          border-radius: 15px 225px 255px 15px 15px 255px 225px 15px;
          border-style: solid;
          border-width: 2px;
          box-shadow: rgba(0, 0, 0, .2) 15px 28px 25px -18px;
          box-sizing: border-box;
          color: #41403e;
          cursor: pointer;
          display: inline-block;
          font-family: Neucha, sans-serif;
          font-size: 1rem;
          line-height: 23px;
          outline: none;
          padding: .75rem;
          text-decoration: none;
          transition: all 235ms ease-in-out;
          border-bottom-left-radius: 15px 255px;
          border-bottom-right-radius: 225px 15px;
          border-top-left-radius: 255px 15px;
          border-top-right-radius: 15px 225px;
          user-select: none;
          -webkit-user-select: none;
          touch-action: manipulation;
      }


      .button-5:hover {
          box-shadow: rgba(0, 0, 0, .3) 2px 8px 8px -5px;
          transform: translate3d(0, 2px, 0);
      }

      .button-5:focus {
          box-shadow: rgba(0, 0, 0, .3) 2px 8px 4px -6px;
      }

      .hero{
          margin-top: -100px;
          background: linear-gradient(to bottom, #160651, #002d71, #004d8a, #006d9b, #228ca8);
          color: #ffffff;
          position: relative;
          animation: bgi 10s infinite;
          background-size: 400% 400%;
          padding-top: Calc(200px + 67px);
      }


      @keyframes bgi {
          0%   {background-position: 0% 0%;}
          25%  {background-position: 100% 100%;}
          50%  {background-position: 0% 0%;}
          75%  {background-position: 100% 100%;}
          100% {background-position: 0% 0%;}
      }

      .hero-title{
          font-size:  21px;
          font-weight: 500;
          line-height: 1.2;
          margin-bottom: 104px;
          text-align: start;
      }

      .hero-title-box{
        text-align: end;
      }

      .hero-img{
          width: 170px;
          position: relative;
          animation: animation-xs 7s infinite;
      }

      @keyframes animation-xs {
          0%   {top: 0px; right: 0px;}
          25%  {top: 10px; right: 0px;}
          50%  {top: 0px; right: 0px;}
          75%  {top: 10px; right: 0px;}
          100% {top: 0px; right: 0px;}
      }

      .partners-box img{
          width: 105px;
      }

      .partners-box{
          background-color: #9f9fa65c;
          padding-top:  67px;
          padding-bottom:  67px;
      }

      .partners-img{
          display: flex;
          justify-content: center;
          align-items: center;
          gap: 20px;
          flex-wrap: wrap;
      }

      .fl-box{
        display: flex;
        flex-direction: column-reverse;
      }

      .main-wrapper{
          display: flex;
          justify-content: center;
          align-items: center;
          margin-bottom: 17px;
      }

      .main-description p{
          font-size:  16px;
          line-height: 1.2;
          margin-bottom: 17px:
      }

      .price{
      font-size:  29px;
      color: #2150b4;
      }

      .how-work-list{
        gap: 17px;
        flex-direction: column-reverse;
        display: flex;
        flex-wrap: wrap;
      }

      .how-work-item{
        display: flex;
        justify-content: stretch;
        flex-direction:  column-reverse;
        align-items: center;
        text-align: center;
        padding: 20px;
        box-shadow: 0px 50px 100px -20px rgba(50, 50, 93, 0.15), 0px 30px 60px -30px rgba(0, 0, 0, 0.2), inset 0px -2px 6px 0px rgba(10, 37, 64, 0.25);
        flex: 1;
      }

      .how-work-svg{
        fill: #2150b4;
        width: 45px;
        height: 45px;
        margin-bottom: 17px;
      }

      .advantages-box p{
        text-align: center;
      }

      .advanteges-text{
        font-size: 20px;
        font-weight:500;
      }

      .reviews-title{
        margin-bottom:  50px;
      }

      .reviews-list{
        gap: 17px;
        display: flex;
        flex-wrap: wrap;
      }

      .reviews-item{
        outline: 4px solid #2150b4;
        padding-top:  50px;
        padding-bottom:  50px;
        padding-left: 20px;
        padding-right: 20px;
        position: relative;
        border-radius: 5px;
        flex: 1;
      }

       .reviews-item:last-child{
        display: flex;
       }

      .svg-box{
        width: 45px;
        height: 45px;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #2150b4;
        border-radius: 50%;
        position: absolute;
        top: -40px;
        left: 15px;
        transform: rotate(180deg);
      }

      .reviews-svg{
        width: 40px;
        height: 40px;
        fill: #ffffff;
      }

       .avatar-box {
        display: flex;
        align-items: center;
        position: absolute;
        bottom: 15px;
        left: 20px;
       }

      .avatar-box img{
        width: 40px;
        border-radius: 50%;
        margin-right: 10px;
        display: none;
      }

      .avatar-box h3{
        font-size: 16px;
        color: #2150b4;
      }


      .contact-form{
          margin: 0 auto;
          box-shadow: 0px 50px 100px -20px rgba(50, 50, 93, 0.15), 0px 30px 60px -30px rgba(0, 0, 0, 0.2), inset 0px -2px 6px 0px rgba(10, 37, 64, 0.25);
          border-radius: 5px;
          text-align: end;
          padding: 20px;
          flex: 1;
        }

        .map-box{
          flex: 1;
          height: 445px;
          border-radius: 5px;
          box-shadow: 0px 50px 100px -20px rgba(50, 50, 93, 0.15), 0px 30px 60px -30px rgba(0, 0, 0, 0.2), inset 0px -2px 6px 0px rgba(10, 37, 64, 0.25);
          padding: 20px;
        }

        .contact-wrapper{
          gap: 10px;
          display: flex;
          flex-direction: column;
          margin-bottom: 7px;
        }
        .input-main-container_block{
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 1rem;
            font-weight: 500;
            line-height: 1.2;
            color: #212529;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            border-radius: 0.25rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        }
        .textarea-main-container_block{
           width: 100%;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            padding: 0.375rem 0.75rem;
        }
        .contact-input{
          padding: 7px;
        }

        .contact-text{
          margin: 0;
          text-align: start;
        }

        .contact-btn{
          margin-top:  17px;
        }
        .main-img {
          object-fit: contain;
          width: 100%;
          height:492px;
        }
        .footer{
            padding-bottom: 0 !important;
        }

          .logo-box{
            gap: 15px;
          }


          .footer{
            padding-top: 0 !important;
          }

          .footer-wrapper .logo{
            align-items: flex-start;
            padding-top: 27px;
            justify-content: center;
          }

          .footer-contacts{
            padding: 28px;
         }

          .footer-list{
            list-style: none;
            margin: 0;
            padding: 0;
            text-align: end;
          }

          .footer-item{
            margin-bottom: 28px;
          }

          .footer-item a{
            word-break: break-all;
            text-decoration: none;
            color: inherit;
          }

          .footer:last-child{
            margin-bottom: 0;
          }

          .footer-called{
            color: #2150b4;
            margin-bottom: 2px;
          }

          .footer-privacy-wrapper{
            padding-top: 20px;
            padding-bottom: 20px;
            box-shadow: 0px 50px 100px -20px rgba(50, 50, 93, 0.15), 0px 30px 60px -30px rgba(0, 0, 0, 0.2), inset 0px -2px 6px 0px rgba(10, 37, 64, 0.25);
            margin-top: 17px;
            display: flex;
            justify-content: space-around;
            gap:  17px;
          }

          .footer-privacy{
            color: #828080;
            display: flex;
            justify-content: center;
            align-items: center;
            text-decoration: none;

            transition: color 300ms cubic-bezier(0.075, 0.82, 0.165, 1);
          }

          .footer-privacy:hover,
          .footer-privacy:focus{
            color: #2150b4;
          }
 
 
      @media (min-width: 768px){
        .section{
          padding-top: 63px;
          padding-bottom: 63px;
        }

          .title{
              margin-bottom:  28px;
          }

          .hero-title{
              font-size:  29px;
              font-weight: 500;
              line-height: 1.2;
              margin-bottom: 104px;
          }

          .hero-btn{
            margin-bottom: 65px;
          }

          .bg-img{
              position: absolute;
              transform: rotate(180deg);
              fill: white;
              overflow: hidden;
              left: 0;
              bottom: -1px;
              width: 100%;
              line-height: 0;
              direction: ltr;
          }


          .hero-img{
              width: 300px;
              animation: animation 7s infinite;
          }

          @keyframes animation {
              0%   {top: 0px; right: 0px;}
              25%  {top: 20px; right: 20px;}
              50%  {top: 0px; right: 0px;}
              75%  {top: 20px; right: 20px;}
              100% {top: 0px; right: 0px;}
          }

          .advantages-box{
            padding: 30px;
            display: flex;
            gap: 20px;
            justify-items: center;
            align-items: center;
            flex-direction: row;
          }

          .advantages-box img{
            min-width: 300px;
          }

          .advantages-box p{
            min-width: calc(100% / 2);
          }

          .reviews-title{
            margin-bottom: 60px;
          }

          .form-box{
            display: flex;
            justify-content: center;
            gap: 7px;
          }

          .contact-form{
            padding: 26px;
          }

          .contact-wrapper{
            margin-bottom: 7px;
          }

          .contact-text{
            text-align: end;
            margin-right: 15px;
          }

          .footer{
            padding-top: 0;
          }

          .footer-contacts{
            text-align: end;
            display: flex;
            align-items: center;
          }

          .footer-wrapper{
            display: flex;
            gap: 10px;
            justify-content: center;
          }

          .footer-wrapper .logo{
            flex: 1;
          }

          .footer-contacts{
            flex: 1;
          }

      }
      .hero{
            padding-top: Calc(200px + 63px) !important;
          }
      @media(max-width: 767px){
        .main-img {
          height: auto;
        }
          .bg-img{
              display: none;
          }



          .advantages-box-s{
            display: flex;
            flex-wrap: wrap;
            flex-direction: column-reverse;
          }

          .reviews-item{
            margin-bottom: 40px;
          }

          .reviews-list{
            flex-direction: column;
          }

          .contact-form{
            margin-bottom: 7px;
          }
           .footer-privacy-wrapper{
            flex-direction: column;
          }
      }

      @media(min-width: 992px){
          .navbar{
              padding-top: calc((100px - 60px) / 2);
              padding-bottom: calc((100px - 60px) / 2);
          }

          .collapse{
              padding: 0;
          }

          .hero-box{
              flex-direction: row;
              z-index: 999;
              position: relative;
          }

          .content__block{
              display: flex;
              gap: 31px;
              flex-direction: column-reverse;
          }

          .content__block > div{
              flex: 1;
          }

          .reviews-title{
            margin-bottom: 60px;
          }

      }

      @media(max-width: 991px){
          .hero-box{
              flex-direction: column-reverse;
          }

          .content__block{
            flex-direction: column !important;
          }
      }

      @media(min-width: 1024px){
          .section{
              padding-top: 63px;
              padding-bottom: 63px;
          }

        
          .svg-box{
            width: 70px;
            height: 70px;
          }

          .reviews-svg{
            width: 50px;
            height: 50px;
          }

          .contact-wrapper{
            grid-template-columns: 0.6fr 1.4fr;
          }
      }
    </style>
    
  </head>

  <body>
    <style>#cookie-banner {position: fixed; bottom: 0; left: 0; right: 0; background-color: #222; color: #fff; padding: 15px; box-shadow: 0 -2px 10px rgba(0,0,0,0.2); display: none; z-index: 1000;}#cookie-banner p {margin: 0; padding: 0; font-size: 14px; line-height: 1.5;}#cookie-banner a {color: #4dabf7; text-decoration: underline;}#cookie-banner .buttons {display: flex; gap: 10px; margin-top: 10px;}#cookie-banner button {padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px;}#cookie-banner .accept {background-color: #2e8b57; color: #fff;}#cookie-banner .close {background-color: #555; color: #fff;}@media (min-width: 768px) {#cookie-banner {padding: 15px 30px;}#cookie-banner .buttons {margin-top: 0; margin-left: auto;}}</style>
<div id="cookie-banner"><p>We use cookies to ensure you get the best experience on our website. <a href="cookie.html">Cookie Policy</a></p><div class="buttons"><button class="accept">Accept</button><button class="close">Close</button></div></div>
<script>document.addEventListener('DOMContentLoaded', function() {if (!localStorage.getItem('cookieConsent')) {document.getElementById('cookie-banner').style.display = 'block';}document.querySelector('.accept').addEventListener('click', function() {localStorage.setItem('cookieConsent', 'accepted');document.getElementById('cookie-banner').style.display = 'none';});document.querySelector('.close').addEventListener('click', function() {localStorage.setItem('cookieConsent', 'closed');document.getElementById('cookie-banner').style.display = 'none';});});</script>
    <section class="header fixed-top">
      <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid container">
          <div class="logo col-3">
            <img src="logo-icon.png" alt="" />
            <h2>Modravoroni</h2>
          </div>

          <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="30"
              height="30"
              fill="#f6f2ee"
              class="bi bi-justify"
              viewBox="0 0 16 16"
            >
              <path
                fill-rule="evenodd"
                d="M2 12.5a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5zm0-3a.5.5 0 0 1 .5-.5h11a.5.5 0 0 1 0 1h-11a.5.5 0 0 1-.5-.5z"
              />
            </svg>
          </button>

          <div
            class="collapse navbar-collapse text-center"
            id="navbarSupportedContent"
          >
            <ul class="navbar-nav me-auto ms-auto mb-2 mb-lg-0">
              <li>
                <a class="nav-link" href="./#home">Home</a>
              </li>
              <li>
                <a class="nav-link" href="./#about-us">About us</a>
              </li>
              
              <li>
                <a class="nav-link" href="./#reviews">Comments</a>
              </li>
              
              
            </ul>

            
          </div>
        </div>
      </nav>
    </section>

    


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-accountby-popup{
		margin: 0px;
		padding: 0px;
		font-family: 'Albert Sans', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 328px 0px;
	}
	.bodyClass1-accountby-popup{
		background: #f8f5f1;
		color: #000000;
	}
	.bodyClass2-accountby-popup{
		background: #fff;
		color: #fff;
	}
	.bodyClass3-accountby-popup{
		background: #fff;
		color: #111;
	}
	.wrapage-block-accountby-popup{
		background-size: 100%;
		width: 100%;
	}
	.box_main-accountby-popup{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-accountby-popup h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-accountby-popup p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-accountby-popup{
		text-align: start;
	}
	.mainBlock-accountby-popup ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-accountby-popup ul>li span{
		font-weight: bold;
	}
	.mainBlock-accountby-popup{
		max-width: 1092px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 10px;
	}
	.mainBlock-accountby-popup .cBlock-accountby-popup{
		text-align: start;
	}

	.bodyClass3-accountby-popup .mainBlock-accountby-popup{
		background: none;
		border-top: 2px dotted #ffe6e6;
		border-bottom: 2px dotted #ffe6e6;
	}
	.bodyClass2-accountby-popup .mainBlock-accountby-popup{
		background: #1A1A2E;
		color: #fff !important;
		box-shadow: 0px 0px 10px #1A1A2E;
	}
	.bodyClass2-accountby-popup .mainBlock-accountby-popup p{
		color: #fff !important;
	}
	.bodyClass1-accountby-popup .mainBlock-accountby-popup{
		background: #FFF7ED;
		color: #000000;
		border-left: 2px solid #616F39;
	}
	.bodyClass1-accountby-popup .mainBlock-accountby-popup p{
		color: #000000 !important;
	}
	.order-accountby-popup{
		font-size: 21px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-accountby-popup p{
			padding: 0px 15px;
		  }
		  .box_main-accountby-popup h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-accountby-popup{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-accountby-popup{
			height: 100%;
		}
	}
</style>
<div class="bodyClass2-accountby-popup" id="mainWrapp-accountby-popup">


	<div class="wrapage-block-accountby-popup">
		<div class="box_main-accountby-popup">
			<div class="mainBlock-accountby-popup">
				<p>Dear Valued Client,</p>
<p>Your confidence in our services is deeply valued. We've successfully received your inquiry and are currently addressing it with the utmost care.</p>
<p>Be assured that our expert team is now diligently working to fulfill your request. Striving for excellence in servicing your needs, our primary aim is to deliver outstanding quality and achieve your complete satisfaction.</p>
<p>Should you have any further questions or need additional support, please feel free to reach out via your preferred method of communication. We cherish each client and are always here to provide assistance.</p>
<p class="cBlock-accountby-popup">Warmest regards, The Team!</p>
			</div>
		</div>
	</div>


</div>



    <section class="section footer" id="contact">
      <div class="container footer-wrapper">
        <div class="logo">
          <div
            class="logo-box d-flex align-items-center justify-content-center"
          >
            <img src="logo-icon.png" alt="" />
            <h2>Modravoroni</h2>
          </div>
        </div>

        
      </div>
      <div class="footer-privacy-wrapper">
        <a class="footer-privacy" href="privacyPolicy.html" target="_blank">Privacy policy</a>
        <a class="footer-privacy" href="terms.html" target="_blank">Terms & Conditions</a>
        <a class="footer-privacy" href="disclaimer.html" target="_blank">Disclaimer</a>
      </div>
    </section>
 
 


 
    

</body>
</html>
