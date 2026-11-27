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
const paymentProof = {
    approve: Object.assign(approve, approve),
    reject: Object.assign(reject, reject),
};

export default paymentProof;
