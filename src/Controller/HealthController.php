<?php

namespace App\Controller;

use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class HealthController extends AbstractController
{
    public function __construct(
        private ?Connection $connection = null
    ) {
    }

    public function check(): Response
    {
        try {
            if ($this->connection === null) {
                return $this->renderFailure();
            }

            $this->connection->executeQuery('SELECT 1');
            return $this->renderSuccess();
        } catch (\Exception $e) {
            return $this->renderFailure();
        }
    }

    private function renderSuccess(): Response
    {
        $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection is working</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .container {
            text-align: center;
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
        }
        h1 {
            color: #10b981;
            font-size: 2.5rem;
            margin-bottom: 2rem;
            font-weight: 700;
        }
        img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }
        .gang {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
        }
        .gang img {
            width: 130px;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Connection is working</h1>
        <img src="/works.jpeg" alt="Success">
        <div class="gang">
            <img src="/symfony.png" alt="">
            x
            <img src="/clevercloud.png" alt="">
            x
            <img src="/phpmorocco.jpg" alt="">
        </div>
    </div>
</body>
</html>
HTML;

        return new Response($html, Response::HTTP_OK);
    }

    private function renderFailure(): Response
    {
        $html = <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection to db failed</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .container {
            text-align: center;
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
        }
        h1 {
            color: #ef4444;
            font-size: 2.5rem;
            margin-bottom: 2rem;
            font-weight: 700;
        }
        img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Connection to db failed</h1>
        <img src="/not working.jpg" alt="Failure">
    </div>
</body>
</html>
HTML;

        return new Response($html, Response::HTTP_SERVICE_UNAVAILABLE);
    }
}

