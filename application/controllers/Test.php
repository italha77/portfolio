<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test extends CI_Controller {
    public function __construct(){
        parent::__construct();
        /*cache control*/
		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('crud_model');
    }   
	
	
	public function test_mail() {
        $to_email = 'webwork.co.in@gmail.com';
        $subject = 'Al Furqan';
        $message = '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Monthly AL Furqan July Edition</title>
    </head>
    <body style="font-family: Arial, sans-serif; background-color: #fdf6f0; margin: 0; padding: 0;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 20px; vertical-align: top;">
                    <div class="container" style="width: 80%; max-width: 600px; margin: 50px auto; text-align: center; background-color: #ffffff; border: 1px solid #d3d3d3; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
                        <div class="header" style="background-color: #5b3a36; padding: 20px 0; border-top-left-radius: 8px; border-top-right-radius: 8px;height:200px;">
                            <!-- Add header content if needed -->
                        </div>
                        <div class="d-flex" style="width: 100%; display: block;">
                          <div class="content" v:rect stroked="f" filled="false" style="width: 80%; background-color: white; margin: 0 auto; box-shadow: 1px 2px 2px 1px #ddd; padding: 20px; margin-top: -203px; position: relative; z-index: 1;">
                            <div class="">
                              <img src="logo.png" alt="AL Furqan Logo" class="logo" style="max-width: 100px;">
                          </div>
                            <h1 style="color:black;">Monthly AL Furqan<br>July Edition is Here!</h1>
                            <p style="color:black;">Check out the latest issue <br> now available on <strong>Monthly AL Furqan</strong>.</p>
                            <p class="content-text" style="margin: 30px 0;">Don\'t miss out on the newest content!</p>
                            <a href="#" class="read-now" style="background-color: #5d3030; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">Read Now</a>
                            <p class="footer-text" style="margin: 60px 0 0 0;color:black;" >Happy reading!<br>Monthly AL Furqan</p>
                         </div>
                        </div>
                        <div class="footer" style="margin-top: 20px;">
                            <p>Need more help?<br><a href="tel:+918174944326" style="color: #5d3030;">We’re here, ready to talk</a></p>
                            <p class="phone">+91 8174944326</p>
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </body>
    </html>';
    
        $this->auth_model->send_simple_mail($message, $to_email, $subject);
    }
    


    }