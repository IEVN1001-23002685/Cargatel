<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generar el sitemap del sitio';
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $sitemap = Sitemap::create()
            ->add(Url::create(route('home')))
            ->add(Url::create(route('cotizacion')))
            ->add(Url::create(route('flota')))
            ->add(Url::create(route('servicios')))
            ->add(Url::create(route('nosotros')));

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('✅ Sitemap generado en public/sitemap.xml');
    }
}
