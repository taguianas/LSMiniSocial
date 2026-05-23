<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class LocaleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $config = config('App');
        $locale = $request->getGet('lang') ?? session('locale') ?? $request->getLocale();

        if (! in_array($locale, $config->supportedLocales, true)) {
            $locale = $config->defaultLocale;
        }

        session()->set('locale', $locale);
        $request->setLocale($locale);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
