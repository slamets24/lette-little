import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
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
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
const page535fd093ca1d5254af5dc12ac208e8d5 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: page535fd093ca1d5254af5dc12ac208e8d5.url(options),
    method: 'get',
})

page535fd093ca1d5254af5dc12ac208e8d5.definition = {
    methods: ["get","head"],
    url: '/about',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
page535fd093ca1d5254af5dc12ac208e8d5.url = (options?: RouteQueryOptions) => {
    return page535fd093ca1d5254af5dc12ac208e8d5.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
page535fd093ca1d5254af5dc12ac208e8d5.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: page535fd093ca1d5254af5dc12ac208e8d5.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
page535fd093ca1d5254af5dc12ac208e8d5.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: page535fd093ca1d5254af5dc12ac208e8d5.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
    const page535fd093ca1d5254af5dc12ac208e8d5Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: page535fd093ca1d5254af5dc12ac208e8d5.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
        page535fd093ca1d5254af5dc12ac208e8d5Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: page535fd093ca1d5254af5dc12ac208e8d5.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/about'
 */
        page535fd093ca1d5254af5dc12ac208e8d5Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: page535fd093ca1d5254af5dc12ac208e8d5.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    page535fd093ca1d5254af5dc12ac208e8d5.form = page535fd093ca1d5254af5dc12ac208e8d5Form
    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
const pageab0cf61a51a9ec85dc2f83c8befd80d5 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pageab0cf61a51a9ec85dc2f83c8befd80d5.url(options),
    method: 'get',
})

pageab0cf61a51a9ec85dc2f83c8befd80d5.definition = {
    methods: ["get","head"],
    url: '/journal',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
pageab0cf61a51a9ec85dc2f83c8befd80d5.url = (options?: RouteQueryOptions) => {
    return pageab0cf61a51a9ec85dc2f83c8befd80d5.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
pageab0cf61a51a9ec85dc2f83c8befd80d5.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pageab0cf61a51a9ec85dc2f83c8befd80d5.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
pageab0cf61a51a9ec85dc2f83c8befd80d5.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pageab0cf61a51a9ec85dc2f83c8befd80d5.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
    const pageab0cf61a51a9ec85dc2f83c8befd80d5Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: pageab0cf61a51a9ec85dc2f83c8befd80d5.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
        pageab0cf61a51a9ec85dc2f83c8befd80d5Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pageab0cf61a51a9ec85dc2f83c8befd80d5.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/journal'
 */
        pageab0cf61a51a9ec85dc2f83c8befd80d5Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pageab0cf61a51a9ec85dc2f83c8befd80d5.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    pageab0cf61a51a9ec85dc2f83c8befd80d5.form = pageab0cf61a51a9ec85dc2f83c8befd80d5Form
    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
const pagede9b04be48bfa2845d30c25784f0eea7 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pagede9b04be48bfa2845d30c25784f0eea7.url(options),
    method: 'get',
})

pagede9b04be48bfa2845d30c25784f0eea7.definition = {
    methods: ["get","head"],
    url: '/size-guide',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
pagede9b04be48bfa2845d30c25784f0eea7.url = (options?: RouteQueryOptions) => {
    return pagede9b04be48bfa2845d30c25784f0eea7.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
pagede9b04be48bfa2845d30c25784f0eea7.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pagede9b04be48bfa2845d30c25784f0eea7.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
pagede9b04be48bfa2845d30c25784f0eea7.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pagede9b04be48bfa2845d30c25784f0eea7.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
    const pagede9b04be48bfa2845d30c25784f0eea7Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: pagede9b04be48bfa2845d30c25784f0eea7.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
        pagede9b04be48bfa2845d30c25784f0eea7Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pagede9b04be48bfa2845d30c25784f0eea7.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/size-guide'
 */
        pagede9b04be48bfa2845d30c25784f0eea7Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pagede9b04be48bfa2845d30c25784f0eea7.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    pagede9b04be48bfa2845d30c25784f0eea7.form = pagede9b04be48bfa2845d30c25784f0eea7Form
    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
const page608d210194fb672a50efe711ede9165c = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: page608d210194fb672a50efe711ede9165c.url(options),
    method: 'get',
})

page608d210194fb672a50efe711ede9165c.definition = {
    methods: ["get","head"],
    url: '/care-guide',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
page608d210194fb672a50efe711ede9165c.url = (options?: RouteQueryOptions) => {
    return page608d210194fb672a50efe711ede9165c.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
page608d210194fb672a50efe711ede9165c.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: page608d210194fb672a50efe711ede9165c.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
page608d210194fb672a50efe711ede9165c.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: page608d210194fb672a50efe711ede9165c.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
    const page608d210194fb672a50efe711ede9165cForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: page608d210194fb672a50efe711ede9165c.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
        page608d210194fb672a50efe711ede9165cForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: page608d210194fb672a50efe711ede9165c.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/care-guide'
 */
        page608d210194fb672a50efe711ede9165cForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: page608d210194fb672a50efe711ede9165c.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    page608d210194fb672a50efe711ede9165c.form = page608d210194fb672a50efe711ede9165cForm
    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
const pageb6d3b768e613fb622a28ae3e1897f5d4 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pageb6d3b768e613fb622a28ae3e1897f5d4.url(options),
    method: 'get',
})

pageb6d3b768e613fb622a28ae3e1897f5d4.definition = {
    methods: ["get","head"],
    url: '/shipping-returns',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
pageb6d3b768e613fb622a28ae3e1897f5d4.url = (options?: RouteQueryOptions) => {
    return pageb6d3b768e613fb622a28ae3e1897f5d4.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
pageb6d3b768e613fb622a28ae3e1897f5d4.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pageb6d3b768e613fb622a28ae3e1897f5d4.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
pageb6d3b768e613fb622a28ae3e1897f5d4.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pageb6d3b768e613fb622a28ae3e1897f5d4.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
    const pageb6d3b768e613fb622a28ae3e1897f5d4Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: pageb6d3b768e613fb622a28ae3e1897f5d4.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
        pageb6d3b768e613fb622a28ae3e1897f5d4Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pageb6d3b768e613fb622a28ae3e1897f5d4.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/shipping-returns'
 */
        pageb6d3b768e613fb622a28ae3e1897f5d4Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pageb6d3b768e613fb622a28ae3e1897f5d4.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    pageb6d3b768e613fb622a28ae3e1897f5d4.form = pageb6d3b768e613fb622a28ae3e1897f5d4Form
    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
const pagea2c058616aeb0c9393ca03a98bc05c02 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pagea2c058616aeb0c9393ca03a98bc05c02.url(options),
    method: 'get',
})

pagea2c058616aeb0c9393ca03a98bc05c02.definition = {
    methods: ["get","head"],
    url: '/privacy',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
pagea2c058616aeb0c9393ca03a98bc05c02.url = (options?: RouteQueryOptions) => {
    return pagea2c058616aeb0c9393ca03a98bc05c02.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
pagea2c058616aeb0c9393ca03a98bc05c02.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pagea2c058616aeb0c9393ca03a98bc05c02.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
pagea2c058616aeb0c9393ca03a98bc05c02.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pagea2c058616aeb0c9393ca03a98bc05c02.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
    const pagea2c058616aeb0c9393ca03a98bc05c02Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: pagea2c058616aeb0c9393ca03a98bc05c02.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
        pagea2c058616aeb0c9393ca03a98bc05c02Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pagea2c058616aeb0c9393ca03a98bc05c02.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/privacy'
 */
        pagea2c058616aeb0c9393ca03a98bc05c02Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pagea2c058616aeb0c9393ca03a98bc05c02.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    pagea2c058616aeb0c9393ca03a98bc05c02.form = pagea2c058616aeb0c9393ca03a98bc05c02Form
    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
const page619dc3a99425f668ea9cab64e6648cb4 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: page619dc3a99425f668ea9cab64e6648cb4.url(options),
    method: 'get',
})

page619dc3a99425f668ea9cab64e6648cb4.definition = {
    methods: ["get","head"],
    url: '/terms',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
page619dc3a99425f668ea9cab64e6648cb4.url = (options?: RouteQueryOptions) => {
    return page619dc3a99425f668ea9cab64e6648cb4.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
page619dc3a99425f668ea9cab64e6648cb4.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: page619dc3a99425f668ea9cab64e6648cb4.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
page619dc3a99425f668ea9cab64e6648cb4.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: page619dc3a99425f668ea9cab64e6648cb4.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
    const page619dc3a99425f668ea9cab64e6648cb4Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: page619dc3a99425f668ea9cab64e6648cb4.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
        page619dc3a99425f668ea9cab64e6648cb4Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: page619dc3a99425f668ea9cab64e6648cb4.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\StorefrontPageController::page
 * @see app/Http/Controllers/StorefrontPageController.php:59
 * @route '/terms'
 */
        page619dc3a99425f668ea9cab64e6648cb4Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: page619dc3a99425f668ea9cab64e6648cb4.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    page619dc3a99425f668ea9cab64e6648cb4.form = page619dc3a99425f668ea9cab64e6648cb4Form

/**
* Multiple routes resolve to \App\Http\Controllers\StorefrontPageController::page, so this export is a
* dictionary keyed by URI rather than a callable. Call a specific route with `page['<uri>'](...)`,
* or import the route by name from your generated `routes/` directory.
*/
export const page = {
    '/about': page535fd093ca1d5254af5dc12ac208e8d5,
    '/journal': pageab0cf61a51a9ec85dc2f83c8befd80d5,
    '/size-guide': pagede9b04be48bfa2845d30c25784f0eea7,
    '/care-guide': page608d210194fb672a50efe711ede9165c,
    '/shipping-returns': pageb6d3b768e613fb622a28ae3e1897f5d4,
    '/privacy': pagea2c058616aeb0c9393ca03a98bc05c02,
    '/terms': page619dc3a99425f668ea9cab64e6648cb4,
}

const StorefrontPageController = { collection, faq, page }

export default StorefrontPageController