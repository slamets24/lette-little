import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\PromoController::store
 * @see app/Http/Controllers/Admin/PromoController.php:76
 * @route '/admin/promos/events'
 */
export const store = (
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/promos/events',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PromoController::store
 * @see app/Http/Controllers/Admin/PromoController.php:76
 * @route '/admin/promos/events'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PromoController::store
 * @see app/Http/Controllers/Admin/PromoController.php:76
 * @route '/admin/promos/events'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::store
 * @see app/Http/Controllers/Admin/PromoController.php:76
 * @route '/admin/promos/events'
 */
const storeForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::store
 * @see app/Http/Controllers/Admin/PromoController.php:76
 * @route '/admin/promos/events'
 */
storeForm.post = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
});

store.form = storeForm;
/**
 * @see \App\Http\Controllers\Admin\PromoController::create
 * @see app/Http/Controllers/Admin/PromoController.php:66
 * @route '/admin/promos/events/create'
 */
export const create = (
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/promos/events/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PromoController::create
 * @see app/Http/Controllers/Admin/PromoController.php:66
 * @route '/admin/promos/events/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\PromoController::create
 * @see app/Http/Controllers/Admin/PromoController.php:66
 * @route '/admin/promos/events/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\PromoController::create
 * @see app/Http/Controllers/Admin/PromoController.php:66
 * @route '/admin/promos/events/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::create
 * @see app/Http/Controllers/Admin/PromoController.php:66
 * @route '/admin/promos/events/create'
 */
const createForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::create
 * @see app/Http/Controllers/Admin/PromoController.php:66
 * @route '/admin/promos/events/create'
 */
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\PromoController::create
 * @see app/Http/Controllers/Admin/PromoController.php:66
 * @route '/admin/promos/events/create'
 */
createForm.head = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: create.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

create.form = createForm;
/**
 * @see \App\Http\Controllers\Admin\PromoController::edit
 * @see app/Http/Controllers/Admin/PromoController.php:71
 * @route '/admin/promos/events/{eventPromo}/edit'
 */
export const edit = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});

edit.definition = {
    methods: ['get', 'head'],
    url: '/admin/promos/events/{eventPromo}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\PromoController::edit
 * @see app/Http/Controllers/Admin/PromoController.php:71
 * @route '/admin/promos/events/{eventPromo}/edit'
 */
edit.url = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { eventPromo: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { eventPromo: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            eventPromo: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        eventPromo:
            typeof args.eventPromo === 'object'
                ? args.eventPromo.id
                : args.eventPromo,
    };

    return (
        edit.definition.url
            .replace('{eventPromo}', parsedArgs.eventPromo.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PromoController::edit
 * @see app/Http/Controllers/Admin/PromoController.php:71
 * @route '/admin/promos/events/{eventPromo}/edit'
 */
edit.get = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\PromoController::edit
 * @see app/Http/Controllers/Admin/PromoController.php:71
 * @route '/admin/promos/events/{eventPromo}/edit'
 */
edit.head = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::edit
 * @see app/Http/Controllers/Admin/PromoController.php:71
 * @route '/admin/promos/events/{eventPromo}/edit'
 */
const editForm = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::edit
 * @see app/Http/Controllers/Admin/PromoController.php:71
 * @route '/admin/promos/events/{eventPromo}/edit'
 */
editForm.get = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\PromoController::edit
 * @see app/Http/Controllers/Admin/PromoController.php:71
 * @route '/admin/promos/events/{eventPromo}/edit'
 */
editForm.head = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: edit.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

edit.form = editForm;
/**
 * @see \App\Http\Controllers\Admin\PromoController::update
 * @see app/Http/Controllers/Admin/PromoController.php:83
 * @route '/admin/promos/events/{eventPromo}'
 */
export const update = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

update.definition = {
    methods: ['patch'],
    url: '/admin/promos/events/{eventPromo}',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\PromoController::update
 * @see app/Http/Controllers/Admin/PromoController.php:83
 * @route '/admin/promos/events/{eventPromo}'
 */
update.url = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { eventPromo: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { eventPromo: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            eventPromo: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        eventPromo:
            typeof args.eventPromo === 'object'
                ? args.eventPromo.id
                : args.eventPromo,
    };

    return (
        update.definition.url
            .replace('{eventPromo}', parsedArgs.eventPromo.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PromoController::update
 * @see app/Http/Controllers/Admin/PromoController.php:83
 * @route '/admin/promos/events/{eventPromo}'
 */
update.patch = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::update
 * @see app/Http/Controllers/Admin/PromoController.php:83
 * @route '/admin/promos/events/{eventPromo}'
 */
const updateForm = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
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

/**
 * @see \App\Http\Controllers\Admin\PromoController::update
 * @see app/Http/Controllers/Admin/PromoController.php:83
 * @route '/admin/promos/events/{eventPromo}'
 */
updateForm.patch = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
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
/**
 * @see \App\Http\Controllers\Admin\PromoController::toggle
 * @see app/Http/Controllers/Admin/PromoController.php:90
 * @route '/admin/promos/events/{eventPromo}/toggle'
 */
export const toggle = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: toggle.url(args, options),
    method: 'patch',
});

toggle.definition = {
    methods: ['patch'],
    url: '/admin/promos/events/{eventPromo}/toggle',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\PromoController::toggle
 * @see app/Http/Controllers/Admin/PromoController.php:90
 * @route '/admin/promos/events/{eventPromo}/toggle'
 */
toggle.url = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { eventPromo: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { eventPromo: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            eventPromo: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        eventPromo:
            typeof args.eventPromo === 'object'
                ? args.eventPromo.id
                : args.eventPromo,
    };

    return (
        toggle.definition.url
            .replace('{eventPromo}', parsedArgs.eventPromo.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PromoController::toggle
 * @see app/Http/Controllers/Admin/PromoController.php:90
 * @route '/admin/promos/events/{eventPromo}/toggle'
 */
toggle.patch = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: toggle.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::toggle
 * @see app/Http/Controllers/Admin/PromoController.php:90
 * @route '/admin/promos/events/{eventPromo}/toggle'
 */
const toggleForm = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: toggle.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::toggle
 * @see app/Http/Controllers/Admin/PromoController.php:90
 * @route '/admin/promos/events/{eventPromo}/toggle'
 */
toggleForm.patch = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: toggle.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

toggle.form = toggleForm;
/**
 * @see \App\Http\Controllers\Admin\PromoController::duplicate
 * @see app/Http/Controllers/Admin/PromoController.php:97
 * @route '/admin/promos/events/{eventPromo}/duplicate'
 */
export const duplicate = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: duplicate.url(args, options),
    method: 'post',
});

duplicate.definition = {
    methods: ['post'],
    url: '/admin/promos/events/{eventPromo}/duplicate',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\PromoController::duplicate
 * @see app/Http/Controllers/Admin/PromoController.php:97
 * @route '/admin/promos/events/{eventPromo}/duplicate'
 */
duplicate.url = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { eventPromo: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { eventPromo: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            eventPromo: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        eventPromo:
            typeof args.eventPromo === 'object'
                ? args.eventPromo.id
                : args.eventPromo,
    };

    return (
        duplicate.definition.url
            .replace('{eventPromo}', parsedArgs.eventPromo.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PromoController::duplicate
 * @see app/Http/Controllers/Admin/PromoController.php:97
 * @route '/admin/promos/events/{eventPromo}/duplicate'
 */
duplicate.post = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: duplicate.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::duplicate
 * @see app/Http/Controllers/Admin/PromoController.php:97
 * @route '/admin/promos/events/{eventPromo}/duplicate'
 */
const duplicateForm = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: duplicate.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::duplicate
 * @see app/Http/Controllers/Admin/PromoController.php:97
 * @route '/admin/promos/events/{eventPromo}/duplicate'
 */
duplicateForm.post = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: duplicate.url(args, options),
    method: 'post',
});

duplicate.form = duplicateForm;
/**
 * @see \App\Http\Controllers\Admin\PromoController::destroy
 * @see app/Http/Controllers/Admin/PromoController.php:106
 * @route '/admin/promos/events/{eventPromo}'
 */
export const destroy = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/promos/events/{eventPromo}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\PromoController::destroy
 * @see app/Http/Controllers/Admin/PromoController.php:106
 * @route '/admin/promos/events/{eventPromo}'
 */
destroy.url = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { eventPromo: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { eventPromo: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            eventPromo: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        eventPromo:
            typeof args.eventPromo === 'object'
                ? args.eventPromo.id
                : args.eventPromo,
    };

    return (
        destroy.definition.url
            .replace('{eventPromo}', parsedArgs.eventPromo.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\PromoController::destroy
 * @see app/Http/Controllers/Admin/PromoController.php:106
 * @route '/admin/promos/events/{eventPromo}'
 */
destroy.delete = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\PromoController::destroy
 * @see app/Http/Controllers/Admin/PromoController.php:106
 * @route '/admin/promos/events/{eventPromo}'
 */
const destroyForm = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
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
 * @see \App\Http\Controllers\Admin\PromoController::destroy
 * @see app/Http/Controllers/Admin/PromoController.php:106
 * @route '/admin/promos/events/{eventPromo}'
 */
destroyForm.delete = (
    args:
        | { eventPromo: string | number | { id: string | number } }
        | [eventPromo: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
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
const events = {
    store: Object.assign(store, store),
    create: Object.assign(create, create),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    toggle: Object.assign(toggle, toggle),
    duplicate: Object.assign(duplicate, duplicate),
    destroy: Object.assign(destroy, destroy),
};

export default events;
