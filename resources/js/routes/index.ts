import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../wayfinder'
/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
export const login = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})

login.definition = {
    methods: ["get","head"],
    url: '/login',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
login.url = (options?: RouteQueryOptions) => {
    return login.definition.url + queryParams(options)
}

/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
login.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: login.url(options),
    method: 'get',
})
/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
login.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: login.url(options),
    method: 'head',
})

    /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
    const loginForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: login.url(options),
        method: 'get',
    })

            /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
        loginForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: login.url(options),
            method: 'get',
        })
            /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::login
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:47
 * @route '/login'
 */
        loginForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: login.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    login.form = loginForm
/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
export const logout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

logout.definition = {
    methods: ["post"],
    url: '/logout',
} satisfies RouteDefinition<["post"]>

/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
logout.url = (options?: RouteQueryOptions) => {
    return logout.definition.url + queryParams(options)
}

/**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
logout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: logout.url(options),
    method: 'post',
})

    /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
    const logoutForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: logout.url(options),
        method: 'post',
    })

            /**
* @see \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::logout
 * @see vendor/laravel/fortify/src/Http/Controllers/AuthenticatedSessionController.php:100
 * @route '/logout'
 */
        logoutForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: logout.url(options),
            method: 'post',
        })
    
    logout.form = logoutForm
/**
* @see \Laravel\Fortify\Http\Controllers\RegisteredUserController::register
 * @see vendor/laravel/fortify/src/Http/Controllers/RegisteredUserController.php:41
 * @route '/register'
 */
export const register = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: register.url(options),
    method: 'get',
})

register.definition = {
    methods: ["get","head"],
    url: '/register',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Laravel\Fortify\Http\Controllers\RegisteredUserController::register
 * @see vendor/laravel/fortify/src/Http/Controllers/RegisteredUserController.php:41
 * @route '/register'
 */
register.url = (options?: RouteQueryOptions) => {
    return register.definition.url + queryParams(options)
}

/**
* @see \Laravel\Fortify\Http\Controllers\RegisteredUserController::register
 * @see vendor/laravel/fortify/src/Http/Controllers/RegisteredUserController.php:41
 * @route '/register'
 */
register.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: register.url(options),
    method: 'get',
})
/**
* @see \Laravel\Fortify\Http\Controllers\RegisteredUserController::register
 * @see vendor/laravel/fortify/src/Http/Controllers/RegisteredUserController.php:41
 * @route '/register'
 */
register.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: register.url(options),
    method: 'head',
})

    /**
* @see \Laravel\Fortify\Http\Controllers\RegisteredUserController::register
 * @see vendor/laravel/fortify/src/Http/Controllers/RegisteredUserController.php:41
 * @route '/register'
 */
    const registerForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: register.url(options),
        method: 'get',
    })

            /**
* @see \Laravel\Fortify\Http\Controllers\RegisteredUserController::register
 * @see vendor/laravel/fortify/src/Http/Controllers/RegisteredUserController.php:41
 * @route '/register'
 */
        registerForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: register.url(options),
            method: 'get',
        })
            /**
* @see \Laravel\Fortify\Http\Controllers\RegisteredUserController::register
 * @see vendor/laravel/fortify/src/Http/Controllers/RegisteredUserController.php:41
 * @route '/register'
 */
        registerForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: register.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    register.form = registerForm
/**
* @see \App\Http\Controllers\ShopController::home
 * @see app/Http/Controllers/ShopController.php:31
 * @route '/'
 */
export const home = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})

home.definition = {
    methods: ["get","head"],
    url: '/',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ShopController::home
 * @see app/Http/Controllers/ShopController.php:31
 * @route '/'
 */
home.url = (options?: RouteQueryOptions) => {
    return home.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShopController::home
 * @see app/Http/Controllers/ShopController.php:31
 * @route '/'
 */
home.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: home.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ShopController::home
 * @see app/Http/Controllers/ShopController.php:31
 * @route '/'
 */
home.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: home.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ShopController::home
 * @see app/Http/Controllers/ShopController.php:31
 * @route '/'
 */
    const homeForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: home.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ShopController::home
 * @see app/Http/Controllers/ShopController.php:31
 * @route '/'
 */
        homeForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: home.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ShopController::home
 * @see app/Http/Controllers/ShopController.php:31
 * @route '/'
 */
        homeForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: home.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    home.form = homeForm
/**
* @see \App\Http\Controllers\SitemapController::__invoke
 * @see app/Http/Controllers/SitemapController.php:32
 * @route '/sitemap.xml'
 */
export const sitemap = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sitemap.url(options),
    method: 'get',
})

sitemap.definition = {
    methods: ["get","head"],
    url: '/sitemap.xml',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\SitemapController::__invoke
 * @see app/Http/Controllers/SitemapController.php:32
 * @route '/sitemap.xml'
 */
sitemap.url = (options?: RouteQueryOptions) => {
    return sitemap.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SitemapController::__invoke
 * @see app/Http/Controllers/SitemapController.php:32
 * @route '/sitemap.xml'
 */
sitemap.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sitemap.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SitemapController::__invoke
 * @see app/Http/Controllers/SitemapController.php:32
 * @route '/sitemap.xml'
 */
sitemap.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sitemap.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\SitemapController::__invoke
 * @see app/Http/Controllers/SitemapController.php:32
 * @route '/sitemap.xml'
 */
    const sitemapForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: sitemap.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\SitemapController::__invoke
 * @see app/Http/Controllers/SitemapController.php:32
 * @route '/sitemap.xml'
 */
        sitemapForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sitemap.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\SitemapController::__invoke
 * @see app/Http/Controllers/SitemapController.php:32
 * @route '/sitemap.xml'
 */
        sitemapForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sitemap.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    sitemap.form = sitemapForm
/**
* @see \App\Http\Controllers\RobotsController::__invoke
 * @see app/Http/Controllers/RobotsController.php:40
 * @route '/robots.txt'
 */
export const robots = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: robots.url(options),
    method: 'get',
})

robots.definition = {
    methods: ["get","head"],
    url: '/robots.txt',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\RobotsController::__invoke
 * @see app/Http/Controllers/RobotsController.php:40
 * @route '/robots.txt'
 */
robots.url = (options?: RouteQueryOptions) => {
    return robots.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\RobotsController::__invoke
 * @see app/Http/Controllers/RobotsController.php:40
 * @route '/robots.txt'
 */
robots.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: robots.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\RobotsController::__invoke
 * @see app/Http/Controllers/RobotsController.php:40
 * @route '/robots.txt'
 */
robots.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: robots.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\RobotsController::__invoke
 * @see app/Http/Controllers/RobotsController.php:40
 * @route '/robots.txt'
 */
    const robotsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: robots.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\RobotsController::__invoke
 * @see app/Http/Controllers/RobotsController.php:40
 * @route '/robots.txt'
 */
        robotsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: robots.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\RobotsController::__invoke
 * @see app/Http/Controllers/RobotsController.php:40
 * @route '/robots.txt'
 */
        robotsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: robots.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    robots.form = robotsForm
/**
* @see \App\Http\Controllers\ShopController::shop
 * @see app/Http/Controllers/ShopController.php:49
 * @route '/shop'
 */
export const shop = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shop.url(options),
    method: 'get',
})

shop.definition = {
    methods: ["get","head"],
    url: '/shop',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ShopController::shop
 * @see app/Http/Controllers/ShopController.php:49
 * @route '/shop'
 */
shop.url = (options?: RouteQueryOptions) => {
    return shop.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShopController::shop
 * @see app/Http/Controllers/ShopController.php:49
 * @route '/shop'
 */
shop.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shop.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ShopController::shop
 * @see app/Http/Controllers/ShopController.php:49
 * @route '/shop'
 */
shop.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: shop.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ShopController::shop
 * @see app/Http/Controllers/ShopController.php:49
 * @route '/shop'
 */
    const shopForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: shop.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ShopController::shop
 * @see app/Http/Controllers/ShopController.php:49
 * @route '/shop'
 */
        shopForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: shop.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ShopController::shop
 * @see app/Http/Controllers/ShopController.php:49
 * @route '/shop'
 */
        shopForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: shop.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    shop.form = shopForm
/**
* @see \App\Http\Controllers\CartController::cart
 * @see app/Http/Controllers/CartController.php:17
 * @route '/cart'
 */
export const cart = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cart.url(options),
    method: 'get',
})

cart.definition = {
    methods: ["get","head"],
    url: '/cart',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CartController::cart
 * @see app/Http/Controllers/CartController.php:17
 * @route '/cart'
 */
cart.url = (options?: RouteQueryOptions) => {
    return cart.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CartController::cart
 * @see app/Http/Controllers/CartController.php:17
 * @route '/cart'
 */
cart.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: cart.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\CartController::cart
 * @see app/Http/Controllers/CartController.php:17
 * @route '/cart'
 */
cart.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: cart.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\CartController::cart
 * @see app/Http/Controllers/CartController.php:17
 * @route '/cart'
 */
    const cartForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: cart.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\CartController::cart
 * @see app/Http/Controllers/CartController.php:17
 * @route '/cart'
 */
        cartForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: cart.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\CartController::cart
 * @see app/Http/Controllers/CartController.php:17
 * @route '/cart'
 */
        cartForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: cart.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    cart.form = cartForm
/**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:29
 * @route '/checkout'
 */
export const checkout = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: checkout.url(options),
    method: 'get',
})

checkout.definition = {
    methods: ["get","head"],
    url: '/checkout',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:29
 * @route '/checkout'
 */
checkout.url = (options?: RouteQueryOptions) => {
    return checkout.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:29
 * @route '/checkout'
 */
checkout.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: checkout.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:29
 * @route '/checkout'
 */
checkout.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: checkout.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:29
 * @route '/checkout'
 */
    const checkoutForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: checkout.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:29
 * @route '/checkout'
 */
        checkoutForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: checkout.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:29
 * @route '/checkout'
 */
        checkoutForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: checkout.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    checkout.form = checkoutForm
/**
* @see \App\Http\Controllers\StorefrontPageController::collection
 * @see app/Http/Controllers/StorefrontPageController.php:17
 * @route '/collection'
 */
export const collection = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: collection.url(options),
    method: 'get',
})

collection.definition = {
    methods: ["get","head"],
    url: '/collection',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::collection
 * @see app/Http/Controllers/StorefrontPageController.php:17
 * @route '/collection'
 */
collection.url = (options?: RouteQueryOptions) => {
    return collection.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::collection
 * @see app/Http/Controllers/StorefrontPageController.php:17
 * @route '/collection'
 */
collection.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: collection.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::collection
 * @see app/Http/Controllers/StorefrontPageController.php:17
 * @route '/collection'
 */
collection.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: collection.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::collection
 * @see app/Http/Controllers/StorefrontPageController.php:17
 * @route '/collection'
 */
    const collectionForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: collection.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::collection
 * @see app/Http/Controllers/StorefrontPageController.php:17
 * @route '/collection'
 */
        collectionForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: collection.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::collection
 * @see app/Http/Controllers/StorefrontPageController.php:17
 * @route '/collection'
 */
        collectionForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: collection.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    collection.form = collectionForm
/**
* @see \App\Http\Controllers\StorefrontPageController::faq
 * @see app/Http/Controllers/StorefrontPageController.php:69
 * @route '/faq'
 */
export const faq = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: faq.url(options),
    method: 'get',
})

faq.definition = {
    methods: ["get","head"],
    url: '/faq',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::faq
 * @see app/Http/Controllers/StorefrontPageController.php:69
 * @route '/faq'
 */
faq.url = (options?: RouteQueryOptions) => {
    return faq.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::faq
 * @see app/Http/Controllers/StorefrontPageController.php:69
 * @route '/faq'
 */
faq.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: faq.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::faq
 * @see app/Http/Controllers/StorefrontPageController.php:69
 * @route '/faq'
 */
faq.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: faq.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::faq
 * @see app/Http/Controllers/StorefrontPageController.php:69
 * @route '/faq'
 */
    const faqForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: faq.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::faq
 * @see app/Http/Controllers/StorefrontPageController.php:69
 * @route '/faq'
 */
        faqForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: faq.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::faq
 * @see app/Http/Controllers/StorefrontPageController.php:69
 * @route '/faq'
 */
        faqForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: faq.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    faq.form = faqForm
/**
* @see \App\Http\Controllers\AiChatController::chat
 * @see app/Http/Controllers/AiChatController.php:20
 * @route '/chat'
 */
export const chat = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: chat.url(options),
    method: 'post',
})

chat.definition = {
    methods: ["post"],
    url: '/chat',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AiChatController::chat
 * @see app/Http/Controllers/AiChatController.php:20
 * @route '/chat'
 */
chat.url = (options?: RouteQueryOptions) => {
    return chat.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AiChatController::chat
 * @see app/Http/Controllers/AiChatController.php:20
 * @route '/chat'
 */
chat.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: chat.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AiChatController::chat
 * @see app/Http/Controllers/AiChatController.php:20
 * @route '/chat'
 */
    const chatForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: chat.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AiChatController::chat
 * @see app/Http/Controllers/AiChatController.php:20
 * @route '/chat'
 */
        chatForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: chat.url(options),
            method: 'post',
        })
    
    chat.form = chatForm
/**
* @see \App\Http\Controllers\StorefrontPageController::about
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
export const about = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: about.url(options),
    method: 'get',
})

about.definition = {
    methods: ["get","head"],
    url: '/about',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::about
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
about.url = (options?: RouteQueryOptions) => {
    return about.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::about
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
about.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: about.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::about
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
about.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: about.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::about
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
    const aboutForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: about.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::about
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
        aboutForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: about.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::about
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
        aboutForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: about.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    about.form = aboutForm
/**
* @see \App\Http\Controllers\StorefrontPageController::journal
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
export const journal = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: journal.url(options),
    method: 'get',
})

journal.definition = {
    methods: ["get","head"],
    url: '/journal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::journal
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
journal.url = (options?: RouteQueryOptions) => {
    return journal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::journal
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
journal.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: journal.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::journal
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
journal.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: journal.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::journal
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
    const journalForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: journal.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::journal
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
        journalForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: journal.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::journal
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
        journalForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: journal.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    journal.form = journalForm
/**
* @see \App\Http\Controllers\StorefrontPageController::sizeGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
export const sizeGuide = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sizeGuide.url(options),
    method: 'get',
})

sizeGuide.definition = {
    methods: ["get","head"],
    url: '/size-guide',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::sizeGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
sizeGuide.url = (options?: RouteQueryOptions) => {
    return sizeGuide.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::sizeGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
sizeGuide.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sizeGuide.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::sizeGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
sizeGuide.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sizeGuide.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::sizeGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
    const sizeGuideForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: sizeGuide.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::sizeGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
        sizeGuideForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sizeGuide.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::sizeGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
        sizeGuideForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sizeGuide.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    sizeGuide.form = sizeGuideForm
/**
* @see \App\Http\Controllers\StorefrontPageController::careGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
export const careGuide = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: careGuide.url(options),
    method: 'get',
})

careGuide.definition = {
    methods: ["get","head"],
    url: '/care-guide',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::careGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
careGuide.url = (options?: RouteQueryOptions) => {
    return careGuide.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::careGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
careGuide.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: careGuide.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::careGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
careGuide.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: careGuide.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::careGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
    const careGuideForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: careGuide.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::careGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
        careGuideForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: careGuide.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::careGuide
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
        careGuideForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: careGuide.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    careGuide.form = careGuideForm
/**
* @see \App\Http\Controllers\StorefrontPageController::shippingReturns
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
export const shippingReturns = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shippingReturns.url(options),
    method: 'get',
})

shippingReturns.definition = {
    methods: ["get","head"],
    url: '/shipping-returns',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::shippingReturns
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
shippingReturns.url = (options?: RouteQueryOptions) => {
    return shippingReturns.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::shippingReturns
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
shippingReturns.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shippingReturns.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::shippingReturns
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
shippingReturns.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: shippingReturns.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::shippingReturns
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
    const shippingReturnsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: shippingReturns.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::shippingReturns
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
        shippingReturnsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: shippingReturns.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::shippingReturns
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
        shippingReturnsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: shippingReturns.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    shippingReturns.form = shippingReturnsForm
/**
* @see \App\Http\Controllers\StorefrontPageController::privacy
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
export const privacy = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: privacy.url(options),
    method: 'get',
})

privacy.definition = {
    methods: ["get","head"],
    url: '/privacy',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::privacy
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
privacy.url = (options?: RouteQueryOptions) => {
    return privacy.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::privacy
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
privacy.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: privacy.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::privacy
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
privacy.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: privacy.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::privacy
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
    const privacyForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: privacy.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::privacy
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
        privacyForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: privacy.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::privacy
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
        privacyForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: privacy.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    privacy.form = privacyForm
/**
* @see \App\Http\Controllers\StorefrontPageController::terms
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
export const terms = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: terms.url(options),
    method: 'get',
})

terms.definition = {
    methods: ["get","head"],
    url: '/terms',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::terms
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
terms.url = (options?: RouteQueryOptions) => {
    return terms.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::terms
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
terms.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: terms.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::terms
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
terms.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: terms.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::terms
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
    const termsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: terms.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::terms
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
        termsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: terms.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::terms
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
        termsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: terms.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    terms.form = termsForm
/**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:23
 * @route '/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:23
 * @route '/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:23
 * @route '/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:23
 * @route '/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:23
 * @route '/dashboard'
 */
    const dashboardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: dashboard.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:23
 * @route '/dashboard'
 */
        dashboardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\DashboardController::dashboard
 * @see app/Http/Controllers/Admin/DashboardController.php:23
 * @route '/dashboard'
 */
        dashboardForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    dashboard.form = dashboardForm