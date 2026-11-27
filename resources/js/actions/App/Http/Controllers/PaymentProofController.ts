import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\PaymentProofController::approve
 * @see app/Http/Controllers/PaymentProofController.php:30
 * @route '/admin/orders/{order}/payment-proof/approve'
 */
export const approve = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
});

approve.definition = {
    methods: ['post'],
    url: '/admin/orders/{order}/payment-proof/approve',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\PaymentProofController::approve
 * @see app/Http/Controllers/PaymentProofController.php:30
 * @route '/admin/orders/{order}/payment-proof/approve'
 */
approve.url = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { order: args };
    }

    if (
        typeof args === 'object' &&
        !Array.isArray(args) &&
        'order_number' in args
    ) {
        args = { order: args.order_number };
    }

    if (Array.isArray(args)) {
        args = {
            order: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        order:
            typeof args.order === 'object'
                ? args.order.order_number
                : args.order,
    };

    return (
        approve.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\PaymentProofController::approve
 * @see app/Http/Controllers/PaymentProofController.php:30
 * @route '/admin/orders/{order}/payment-proof/approve'
 */
approve.post = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\PaymentProofController::approve
 * @see app/Http/Controllers/PaymentProofController.php:30
 * @route '/admin/orders/{order}/payment-proof/approve'
 */
const approveForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: approve.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\PaymentProofController::approve
 * @see app/Http/Controllers/PaymentProofController.php:30
 * @route '/admin/orders/{order}/payment-proof/approve'
 */
approveForm.post = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: approve.url(args, options),
    method: 'post',
});

approve.form = approveForm;
/**
 * @see \App\Http\Controllers\PaymentProofController::reject
 * @see app/Http/Controllers/PaymentProofController.php:37
 * @route '/admin/orders/{order}/payment-proof/reject'
 */
export const reject = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
});

reject.definition = {
    methods: ['post'],
    url: '/admin/orders/{order}/payment-proof/reject',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\PaymentProofController::reject
 * @see app/Http/Controllers/PaymentProofController.php:37
 * @route '/admin/orders/{order}/payment-proof/reject'
 */
reject.url = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { order: args };
    }

    if (
        typeof args === 'object' &&
        !Array.isArray(args) &&
        'order_number' in args
    ) {
        args = { order: args.order_number };
    }

    if (Array.isArray(args)) {
        args = {
            order: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        order:
            typeof args.order === 'object'
                ? args.order.order_number
                : args.order,
    };

    return (
        reject.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\PaymentProofController::reject
 * @see app/Http/Controllers/PaymentProofController.php:37
 * @route '/admin/orders/{order}/payment-proof/reject'
 */
reject.post = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: reject.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\PaymentProofController::reject
 * @see app/Http/Controllers/PaymentProofController.php:37
 * @route '/admin/orders/{order}/payment-proof/reject'
 */
const rejectForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: reject.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\PaymentProofController::reject
 * @see app/Http/Controllers/PaymentProofController.php:37
 * @route '/admin/orders/{order}/payment-proof/reject'
 */
rejectForm.post = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: reject.url(args, options),
    method: 'post',
});

reject.form = rejectForm;
/**
 * @see \App\Http\Controllers\PaymentProofController::store
 * @see app/Http/Controllers/PaymentProofController.php:16
 * @route '/orders/{order}/payment-proof'
 */
export const store = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/orders/{order}/payment-proof',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\PaymentProofController::store
 * @see app/Http/Controllers/PaymentProofController.php:16
 * @route '/orders/{order}/payment-proof'
 */
store.url = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { order: args };
    }

    if (
        typeof args === 'object' &&
        !Array.isArray(args) &&
        'order_number' in args
    ) {
        args = { order: args.order_number };
    }

    if (Array.isArray(args)) {
        args = {
            order: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        order:
            typeof args.order === 'object'
                ? args.order.order_number
                : args.order,
    };

    return (
        store.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\PaymentProofController::store
 * @see app/Http/Controllers/PaymentProofController.php:16
 * @route '/orders/{order}/payment-proof'
 */
store.post = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\PaymentProofController::store
 * @see app/Http/Controllers/PaymentProofController.php:16
 * @route '/orders/{order}/payment-proof'
 */
const storeForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\PaymentProofController::store
 * @see app/Http/Controllers/PaymentProofController.php:16
 * @route '/orders/{order}/payment-proof'
 */
storeForm.post = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
});

store.form = storeForm;
/**
 * @see \App\Http\Controllers\PaymentProofController::show
 * @see app/Http/Controllers/PaymentProofController.php:23
 * @route '/orders/{order}/payment-proof'
 */
export const show = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/orders/{order}/payment-proof',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\PaymentProofController::show
 * @see app/Http/Controllers/PaymentProofController.php:23
 * @route '/orders/{order}/payment-proof'
 */
show.url = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { order: args };
    }

    if (
        typeof args === 'object' &&
        !Array.isArray(args) &&
        'order_number' in args
    ) {
        args = { order: args.order_number };
    }

    if (Array.isArray(args)) {
        args = {
            order: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        order:
            typeof args.order === 'object'
                ? args.order.order_number
                : args.order,
    };

    return (
        show.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\PaymentProofController::show
 * @see app/Http/Controllers/PaymentProofController.php:23
 * @route '/orders/{order}/payment-proof'
 */
show.get = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\PaymentProofController::show
 * @see app/Http/Controllers/PaymentProofController.php:23
 * @route '/orders/{order}/payment-proof'
 */
show.head = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\PaymentProofController::show
 * @see app/Http/Controllers/PaymentProofController.php:23
 * @route '/orders/{order}/payment-proof'
 */
const showForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\PaymentProofController::show
 * @see app/Http/Controllers/PaymentProofController.php:23
 * @route '/orders/{order}/payment-proof'
 */
showForm.get = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\PaymentProofController::show
 * @see app/Http/Controllers/PaymentProofController.php:23
 * @route '/orders/{order}/payment-proof'
 */
showForm.head = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

show.form = showForm;
const PaymentProofController = { approve, reject, store, show };

export default PaymentProofController;
