import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../wayfinder';
import paymentProof from './payment-proof';
/**
 * @see \App\Http\Controllers\Admin\OrderController::destroy
 * @see app/Http/Controllers/Admin/OrderController.php:21
 * @route '/admin/orders/{order}'
 */
export const destroy = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/orders/{order}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\OrderController::destroy
 * @see app/Http/Controllers/Admin/OrderController.php:21
 * @route '/admin/orders/{order}'
 */
destroy.url = (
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
        destroy.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\OrderController::destroy
 * @see app/Http/Controllers/Admin/OrderController.php:21
 * @route '/admin/orders/{order}'
 */
destroy.delete = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\OrderController::destroy
 * @see app/Http/Controllers/Admin/OrderController.php:21
 * @route '/admin/orders/{order}'
 */
const destroyForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OrderController::destroy
 * @see app/Http/Controllers/Admin/OrderController.php:21
 * @route '/admin/orders/{order}'
 */
destroyForm.delete = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

destroy.form = destroyForm;
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shipment
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
 */
export const shipment = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: shipment.url(args, options),
    method: 'post',
});

shipment.definition = {
    methods: ['post'],
    url: '/admin/orders/{order}/biteship-shipment',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shipment
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
 */
shipment.url = (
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
        shipment.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shipment
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
 */
shipment.post = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: shipment.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shipment
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
 */
const shipmentForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: shipment.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shipment
 * @see app/Http/Controllers/Admin/OrderShippingController.php:19
 * @route '/admin/orders/{order}/biteship-shipment'
 */
shipmentForm.post = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: shipment.url(args, options),
    method: 'post',
});

shipment.form = shipmentForm;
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
 * @see \App\Http\Controllers\Admin\OrderShippingController::shippingLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
export const shippingLabel = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: shippingLabel.url(args, options),
    method: 'get',
});

shippingLabel.definition = {
    methods: ['get', 'head'],
    url: '/admin/orders/{order}/shipping-label',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shippingLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
shippingLabel.url = (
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
        shippingLabel.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shippingLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
shippingLabel.get = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: shippingLabel.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shippingLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
shippingLabel.head = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: shippingLabel.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shippingLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
const shippingLabelForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: shippingLabel.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shippingLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
shippingLabelForm.get = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: shippingLabel.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\OrderShippingController::shippingLabel
 * @see app/Http/Controllers/Admin/OrderShippingController.php:26
 * @route '/admin/orders/{order}/shipping-label'
 */
shippingLabelForm.head = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: shippingLabel.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

shippingLabel.form = shippingLabelForm;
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
/**
 * @see \App\Http\Controllers\Admin\OrderController::index
 * @see app/Http/Controllers/Admin/OrderController.php:31
 * @route '/admin/orders'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/orders',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\OrderController::index
 * @see app/Http/Controllers/Admin/OrderController.php:31
 * @route '/admin/orders'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\OrderController::index
 * @see app/Http/Controllers/Admin/OrderController.php:31
 * @route '/admin/orders'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\OrderController::index
 * @see app/Http/Controllers/Admin/OrderController.php:31
 * @route '/admin/orders'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\OrderController::index
 * @see app/Http/Controllers/Admin/OrderController.php:31
 * @route '/admin/orders'
 */
const indexForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\OrderController::index
 * @see app/Http/Controllers/Admin/OrderController.php:31
 * @route '/admin/orders'
 */
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\OrderController::index
 * @see app/Http/Controllers/Admin/OrderController.php:31
 * @route '/admin/orders'
 */
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

index.form = indexForm;
/**
 * @see \App\Http\Controllers\Admin\OrderController::show
 * @see app/Http/Controllers/Admin/OrderController.php:53
 * @route '/admin/orders/{order}'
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
    url: '/admin/orders/{order}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\OrderController::show
 * @see app/Http/Controllers/Admin/OrderController.php:53
 * @route '/admin/orders/{order}'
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
 * @see \App\Http\Controllers\Admin\OrderController::show
 * @see app/Http/Controllers/Admin/OrderController.php:53
 * @route '/admin/orders/{order}'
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
 * @see \App\Http\Controllers\Admin\OrderController::show
 * @see app/Http/Controllers/Admin/OrderController.php:53
 * @route '/admin/orders/{order}'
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
 * @see \App\Http\Controllers\Admin\OrderController::show
 * @see app/Http/Controllers/Admin/OrderController.php:53
 * @route '/admin/orders/{order}'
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
 * @see \App\Http\Controllers\Admin\OrderController::show
 * @see app/Http/Controllers/Admin/OrderController.php:53
 * @route '/admin/orders/{order}'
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
 * @see \App\Http\Controllers\Admin\OrderController::show
 * @see app/Http/Controllers/Admin/OrderController.php:53
 * @route '/admin/orders/{order}'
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
/**
 * @see \App\Http\Controllers\Admin\OrderController::update
 * @see app/Http/Controllers/Admin/OrderController.php:73
 * @route '/admin/orders/{order}'
 */
export const update = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put', 'patch'],
    url: '/admin/orders/{order}',
} satisfies RouteDefinition<['put', 'patch']>;

/**
 * @see \App\Http\Controllers\Admin\OrderController::update
 * @see app/Http/Controllers/Admin/OrderController.php:73
 * @route '/admin/orders/{order}'
 */
update.url = (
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
        update.definition.url
            .replace('{order}', parsedArgs.order.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\OrderController::update
 * @see app/Http/Controllers/Admin/OrderController.php:73
 * @route '/admin/orders/{order}'
 */
update.put = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});
/**
 * @see \App\Http\Controllers\Admin\OrderController::update
 * @see app/Http/Controllers/Admin/OrderController.php:73
 * @route '/admin/orders/{order}'
 */
update.patch = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\OrderController::update
 * @see app/Http/Controllers/Admin/OrderController.php:73
 * @route '/admin/orders/{order}'
 */
const updateForm = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\OrderController::update
 * @see app/Http/Controllers/Admin/OrderController.php:73
 * @route '/admin/orders/{order}'
 */
updateForm.put = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});
/**
 * @see \App\Http\Controllers\Admin\OrderController::update
 * @see app/Http/Controllers/Admin/OrderController.php:73
 * @route '/admin/orders/{order}'
 */
updateForm.patch = (
    args:
        | { order: string | number | { order_number: string | number } }
        | [order: string | number | { order_number: string | number }]
        | string
        | number
        | { order_number: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

update.form = updateForm;
const orders = {
    paymentProof: Object.assign(paymentProof, paymentProof),
    destroy: Object.assign(destroy, destroy),
    shipment: Object.assign(shipment, shipment),
    waybill: Object.assign(waybill, waybill),
    shippingLabel: Object.assign(shippingLabel, shippingLabel),
    officialLabel: Object.assign(officialLabel, officialLabel),
    index: Object.assign(index, index),
    show: Object.assign(show, show),
    update: Object.assign(update, update),
};

export default orders;
