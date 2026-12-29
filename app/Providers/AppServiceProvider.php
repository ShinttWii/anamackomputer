<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Gunakan Bootstrap 5 pagination
        Paginator::useBootstrapFive();

        // Share nomor WhatsApp ke semua view layouts/customer
        View::composer('layouts.customer', function ($view) {
            $waNumber = \App\Models\SiteSetting::get('whatsapp_number', '085863437122');
            // Normalkan ke format internasional tanpa + (62xxx)
            // Handle: 08xxx → 628xxx | 628xxx → tetap | 8xxx → 628xxx | +628xxx → 628xxx
            $waNumber = preg_replace('/\D/', '', $waNumber); // hapus non-digit dulu
            if (str_starts_with($waNumber, '62')) {
                // sudah benar: 628xxx
            } elseif (str_starts_with($waNumber, '0')) {
                $waNumber = '62' . substr($waNumber, 1); // 08xxx → 628xxx
            } else {
                $waNumber = '62' . $waNumber; // 8xxx → 628xxx
            }
            $view->with('waNumber', $waNumber);
        });

        // Force APP_URL via resolving callback — aman dipanggil kapanpun URL service siap
        $this->app->resolving('url', function ($url, $app) {
            $appUrl = rtrim($app['config']['app.url'] ?? '', '/');
            if ($appUrl) {
                $url->forceRootUrl($appUrl);
            }
        });

        // Patch SMTP — nonaktifkan SSL verify untuk XAMPP localhost
        Mail::extend('smtp', function (array $config) {
            $encryption  = strtolower($config['encryption'] ?? 'tls');
            $port        = (int) ($config['port'] ?? 587);
            $implicitTls = ($encryption === 'ssl' || $port === 465);

            $transport = new EsmtpTransport(
                host:       $config['host'] ?? '127.0.0.1',
                port:       $port,
                tls:        $implicitTls,
                dispatcher: null,
                logger:     null
            );

            if (!empty($config['username'])) {
                $transport->setUsername($config['username']);
            }
            if (!empty($config['password'])) {
                $transport->setPassword($config['password']);
            }

            $stream = $transport->getStream();
            $stream->setStreamOptions([
                'ssl' => [
                    'allow_self_signed' => true,
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                ],
            ]);

            return $transport;
        });
    }
}
