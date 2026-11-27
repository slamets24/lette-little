import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::store
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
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
    url: '/admin/orders/{order}/biteship-shipment',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::store
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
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
 * @see \App\Http\Controllers\Admin\OrderShippingController::store
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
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
 * @see \App\Http\Controllers\Admin\OrderShippingController::store
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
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
 * @see \App\Http\Controllers\Admin\OrderShippingController::store
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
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
 * @see \App\Http\Controllers\Admin\OrderShippingController::waybill
 * @see app/Http/Controllers/Admin/OrderShippingController.php:33
 * @route '/admin/orders/{order}/waybill'
 */
export const waybill = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: waybill.url(args, options),
    method: 'patch',
});

waybill.definition = {
    methods: ['patch'],
    url: '/admin/orders/{order}/waybill',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::waybill
 * @see app/Http/Controllers/Admin/OrderShippingController.php:33
 * @route '/admin/orders/{order}/waybill'
 */
waybill.url = (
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
        waybill.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::waybill
 * @see app/Http/Controllers/Admin/OrderShippingController.php:33
 * @route '/admin/orders/{order}/waybill'
 */
waybill.patch = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: waybill.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::waybill
 * @see app/Http/Controllers/Admin/OrderShippingController.php:33
 * @route '/admin/orders/{order}/waybill'
 */
const waybillForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: waybill.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::waybill
 * @see app/Http/Controllers/Admin/OrderShippingController.php:33
 * @route '/admin/orders/{order}/waybill'
 */
waybillForm.patch = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: waybill.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

waybill.form = waybillForm;
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::label
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
export const label = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: label.url(args, options),
    method: 'get',
});

label.definition = {
    methods: ['get', 'head'],
    url: '/admin/orders/{order}/shipping-label',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::label
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
label.url = (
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
        label.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::label
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
label.get = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: label.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::label
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
label.head = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: label.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::label
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
const labelForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: label.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::label
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
labelForm.get = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: label.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::label
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
labelForm.head = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: label.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

label.form = labelForm;
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::officialLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:46
 * @route '/admin/orders/{order}/official-shipping-label'
 */
export const officialLabel = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: officialLabel.url(args, options),
    method: 'get',
});

officialLabel.definition = {
    methods: ['get', 'head'],
    url: '/admin/orders/{order}/official-shipping-label',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::officialLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:46
 * @route '/admin/orders/{order}/official-shipping-label'
 */
officialLabel.url = (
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
        officialLabel.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::officialLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:46
 * @route '/admin/orders/{order}/official-shipping-label'
 */
officialLabel.get = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: officialLabel.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::officialLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:46
 * @route '/admin/orders/{order}/official-shipping-label'
 */
officialLabel.head = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: officialLabel.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::officialLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:46
 * @route '/admin/orders/{order}/official-shipping-label'
 */
const officialLabelForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: officialLabel.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::officialLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:46
 * @route '/admin/orders/{order}/official-shipping-label'
 */
officialLabelForm.get = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: officialLabel.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::officialLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:46
 * @route '/admin/orders/{order}/official-shipping-label'
 */
officialLabelForm.head = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: officialLabel.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

officialLabel.form = officialLabelForm;
const OrderShippingController = { store, waybill, label, officialLabel };

export default OrderShippingController;
