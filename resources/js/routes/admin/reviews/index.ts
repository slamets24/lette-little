import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\ReviewController::index
 * @see app/Http/Controllers/Admin/ReviewController.php:15
 * @route '/admin/reviews'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/reviews',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ReviewController::index
 * @see app/Http/Controllers/Admin/ReviewController.php:15
 * @route '/admin/reviews'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ReviewController::index
 * @see app/Http/Controllers/Admin/ReviewController.php:15
 * @route '/admin/reviews'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ReviewController::index
 * @see app/Http/Controllers/Admin/ReviewController.php:15
 * @route '/admin/reviews'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::index
 * @see app/Http/Controllers/Admin/ReviewController.php:15
 * @route '/admin/reviews'
 */
const indexForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::index
 * @see app/Http/Controllers/Admin/ReviewController.php:15
 * @route '/admin/reviews'
 */
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ReviewController::index
 * @see app/Http/Controllers/Admin/ReviewController.php:15
 * @route '/admin/reviews'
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
 * @see \App\Http\Controllers\Admin\ReviewController::approve
 * @see app/Http/Controllers/Admin/ReviewController.php:46
 * @route '/admin/reviews/{testimonial}/approve'
 */
export const approve = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
});

approve.definition = {
    methods: ['post'],
    url: '/admin/reviews/{testimonial}/approve',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ReviewController::approve
 * @see app/Http/Controllers/Admin/ReviewController.php:46
 * @route '/admin/reviews/{testimonial}/approve'
 */
approve.url = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { testimonial: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { testimonial: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            testimonial: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        testimonial:
            typeof args.testimonial === 'object'
                ? args.testimonial.id
                : args.testimonial,
    };

    return (
        approve.definition.url
            .replace('{testimonial}', parsedArgs.testimonial.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\ReviewController::approve
 * @see app/Http/Controllers/Admin/ReviewController.php:46
 * @route '/admin/reviews/{testimonial}/approve'
 */
approve.post = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: approve.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::approve
 * @see app/Http/Controllers/Admin/ReviewController.php:46
 * @route '/admin/reviews/{testimonial}/approve'
 */
const approveForm = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: approve.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::approve
 * @see app/Http/Controllers/Admin/ReviewController.php:46
 * @route '/admin/reviews/{testimonial}/approve'
 */
approveForm.post = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: approve.url(args, options),
    method: 'post',
});

approve.form = approveForm;
/**
 * @see \App\Http\Controllers\Admin\ReviewController::unpublish
 * @see app/Http/Controllers/Admin/ReviewController.php:53
 * @route '/admin/reviews/{testimonial}/unpublish'
 */
export const unpublish = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: unpublish.url(args, options),
    method: 'post',
});

unpublish.definition = {
    methods: ['post'],
    url: '/admin/reviews/{testimonial}/unpublish',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ReviewController::unpublish
 * @see app/Http/Controllers/Admin/ReviewController.php:53
 * @route '/admin/reviews/{testimonial}/unpublish'
 */
unpublish.url = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { testimonial: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { testimonial: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            testimonial: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        testimonial:
            typeof args.testimonial === 'object'
                ? args.testimonial.id
                : args.testimonial,
    };

    return (
        unpublish.definition.url
            .replace('{testimonial}', parsedArgs.testimonial.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\ReviewController::unpublish
 * @see app/Http/Controllers/Admin/ReviewController.php:53
 * @route '/admin/reviews/{testimonial}/unpublish'
 */
unpublish.post = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: unpublish.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::unpublish
 * @see app/Http/Controllers/Admin/ReviewController.php:53
 * @route '/admin/reviews/{testimonial}/unpublish'
 */
const unpublishForm = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: unpublish.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::unpublish
 * @see app/Http/Controllers/Admin/ReviewController.php:53
 * @route '/admin/reviews/{testimonial}/unpublish'
 */
unpublishForm.post = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: unpublish.url(args, options),
    method: 'post',
});

unpublish.form = unpublishForm;
/**
 * @see \App\Http\Controllers\Admin\ReviewController::create
 * @see app/Http/Controllers/Admin/ReviewController.php:20
 * @route '/admin/reviews/create'
 */
export const create = (
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});

create.definition = {
    methods: ['get', 'head'],
    url: '/admin/reviews/create',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ReviewController::create
 * @see app/Http/Controllers/Admin/ReviewController.php:20
 * @route '/admin/reviews/create'
 */
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ReviewController::create
 * @see app/Http/Controllers/Admin/ReviewController.php:20
 * @route '/admin/reviews/create'
 */
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ReviewController::create
 * @see app/Http/Controllers/Admin/ReviewController.php:20
 * @route '/admin/reviews/create'
 */
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::create
 * @see app/Http/Controllers/Admin/ReviewController.php:20
 * @route '/admin/reviews/create'
 */
const createForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::create
 * @see app/Http/Controllers/Admin/ReviewController.php:20
 * @route '/admin/reviews/create'
 */
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ReviewController::create
 * @see app/Http/Controllers/Admin/ReviewController.php:20
 * @route '/admin/reviews/create'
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
 * @see \App\Http\Controllers\Admin\ReviewController::store
 * @see app/Http/Controllers/Admin/ReviewController.php:25
 * @route '/admin/reviews'
 */
export const store = (
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/reviews',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ReviewController::store
 * @see app/Http/Controllers/Admin/ReviewController.php:25
 * @route '/admin/reviews'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\ReviewController::store
 * @see app/Http/Controllers/Admin/ReviewController.php:25
 * @route '/admin/reviews'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::store
 * @see app/Http/Controllers/Admin/ReviewController.php:25
 * @route '/admin/reviews'
 */
const storeForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::store
 * @see app/Http/Controllers/Admin/ReviewController.php:25
 * @route '/admin/reviews'
 */
storeForm.post = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
});

store.form = storeForm;
/**
 * @see \App\Http\Controllers\Admin\ReviewController::edit
 * @see app/Http/Controllers/Admin/ReviewController.php:32
 * @route '/admin/reviews/{testimonial}/edit'
 */
export const edit = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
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
    url: '/admin/reviews/{testimonial}/edit',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\ReviewController::edit
 * @see app/Http/Controllers/Admin/ReviewController.php:32
 * @route '/admin/reviews/{testimonial}/edit'
 */
edit.url = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { testimonial: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { testimonial: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            testimonial: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        testimonial:
            typeof args.testimonial === 'object'
                ? args.testimonial.id
                : args.testimonial,
    };

    return (
        edit.definition.url
            .replace('{testimonial}', parsedArgs.testimonial.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\ReviewController::edit
 * @see app/Http/Controllers/Admin/ReviewController.php:32
 * @route '/admin/reviews/{testimonial}/edit'
 */
edit.get = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ReviewController::edit
 * @see app/Http/Controllers/Admin/ReviewController.php:32
 * @route '/admin/reviews/{testimonial}/edit'
 */
edit.head = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::edit
 * @see app/Http/Controllers/Admin/ReviewController.php:32
 * @route '/admin/reviews/{testimonial}/edit'
 */
const editForm = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::edit
 * @see app/Http/Controllers/Admin/ReviewController.php:32
 * @route '/admin/reviews/{testimonial}/edit'
 */
editForm.get = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: edit.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\ReviewController::edit
 * @see app/Http/Controllers/Admin/ReviewController.php:32
 * @route '/admin/reviews/{testimonial}/edit'
 */
editForm.head = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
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
 * @see \App\Http\Controllers\Admin\ReviewController::update
 * @see app/Http/Controllers/Admin/ReviewController.php:39
 * @route '/admin/reviews/{testimonial}'
 */
export const update = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

update.definition = {
    methods: ['put'],
    url: '/admin/reviews/{testimonial}',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\ReviewController::update
 * @see app/Http/Controllers/Admin/ReviewController.php:39
 * @route '/admin/reviews/{testimonial}'
 */
update.url = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { testimonial: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { testimonial: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            testimonial: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        testimonial:
            typeof args.testimonial === 'object'
                ? args.testimonial.id
                : args.testimonial,
    };

    return (
        update.definition.url
            .replace('{testimonial}', parsedArgs.testimonial.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\ReviewController::update
 * @see app/Http/Controllers/Admin/ReviewController.php:39
 * @route '/admin/reviews/{testimonial}'
 */
update.put = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::update
 * @see app/Http/Controllers/Admin/ReviewController.php:39
 * @route '/admin/reviews/{testimonial}'
 */
const updateForm = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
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
 * @see \App\Http\Controllers\Admin\ReviewController::update
 * @see app/Http/Controllers/Admin/ReviewController.php:39
 * @route '/admin/reviews/{testimonial}'
 */
updateForm.put = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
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

update.form = updateForm;
/**
 * @see \App\Http\Controllers\Admin\ReviewController::destroy
 * @see app/Http/Controllers/Admin/ReviewController.php:60
 * @route '/admin/reviews/{testimonial}'
 */
export const destroy = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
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
    url: '/admin/reviews/{testimonial}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\ReviewController::destroy
 * @see app/Http/Controllers/Admin/ReviewController.php:60
 * @route '/admin/reviews/{testimonial}'
 */
destroy.url = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { testimonial: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { testimonial: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            testimonial: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        testimonial:
            typeof args.testimonial === 'object'
                ? args.testimonial.id
                : args.testimonial,
    };

    return (
        destroy.definition.url
            .replace('{testimonial}', parsedArgs.testimonial.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\ReviewController::destroy
 * @see app/Http/Controllers/Admin/ReviewController.php:60
 * @route '/admin/reviews/{testimonial}'
 */
destroy.delete = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
        | string
        | number
        | { id: string | number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\ReviewController::destroy
 * @see app/Http/Controllers/Admin/ReviewController.php:60
 * @route '/admin/reviews/{testimonial}'
 */
const destroyForm = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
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
 * @see \App\Http\Controllers\Admin\ReviewController::destroy
 * @see app/Http/Controllers/Admin/ReviewController.php:60
 * @route '/admin/reviews/{testimonial}'
 */
destroyForm.delete = (
    args:
        | { testimonial: string | number | { id: string | number } }
        | [testimonial: string | number | { id: string | number }]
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
const reviews = {
    index: Object.assign(index, index),
    approve: Object.assign(approve, approve),
    unpublish: Object.assign(unpublish, unpublish),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    edit: Object.assign(edit, edit),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
};

export default reviews;
