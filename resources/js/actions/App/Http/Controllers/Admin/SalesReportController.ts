import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\SalesReportController::index
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/reports/sales',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\SalesReportController::index
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\SalesReportController::index
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\SalesReportController::index
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\SalesReportController::index
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\SalesReportController::index
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\SalesReportController::index
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\Admin\SalesReportController::exportMethod
 * @see app/Http/Controllers/Admin/SalesReportController.php:30
 * @route '/admin/reports/sales/export'
 */
export const exportMethod = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})

exportMethod.definition = {
    methods: ["get","head"],
    url: '/admin/reports/sales/export',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\SalesReportController::exportMethod
 * @see app/Http/Controllers/Admin/SalesReportController.php:30
 * @route '/admin/reports/sales/export'
 */
exportMethod.url = (options?: RouteQueryOptions) => {
    return exportMethod.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\SalesReportController::exportMethod
 * @see app/Http/Controllers/Admin/SalesReportController.php:30
 * @route '/admin/reports/sales/export'
 */
exportMethod.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportMethod.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\SalesReportController::exportMethod
 * @see app/Http/Controllers/Admin/SalesReportController.php:30
 * @route '/admin/reports/sales/export'
 */
exportMethod.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportMethod.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\SalesReportController::exportMethod
 * @see app/Http/Controllers/Admin/SalesReportController.php:30
 * @route '/admin/reports/sales/export'
 */
    const exportMethodForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: exportMethod.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\SalesReportController::exportMethod
 * @see app/Http/Controllers/Admin/SalesReportController.php:30
 * @route '/admin/reports/sales/export'
 */
        exportMethodForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: exportMethod.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\SalesReportController::exportMethod
 * @see app/Http/Controllers/Admin/SalesReportController.php:30
 * @route '/admin/reports/sales/export'
 */
        exportMethodForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: exportMethod.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    exportMethod.form = exportMethodForm
/**
* @see \App\Http\Controllers\Admin\SalesReportController::template
 * @see app/Http/Controllers/Admin/SalesReportController.php:35
 * @route '/admin/reports/sales/template'
 */
export const template = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: template.url(options),
    method: 'get',
})

template.definition = {
    methods: ["get","head"],
    url: '/admin/reports/sales/template',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\SalesReportController::template
 * @see app/Http/Controllers/Admin/SalesReportController.php:35
 * @route '/admin/reports/sales/template'
 */
template.url = (options?: RouteQueryOptions) => {
    return template.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\SalesReportController::template
 * @see app/Http/Controllers/Admin/SalesReportController.php:35
 * @route '/admin/reports/sales/template'
 */
template.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: template.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\SalesReportController::template
 * @see app/Http/Controllers/Admin/SalesReportController.php:35
 * @route '/admin/reports/sales/template'
 */
template.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: template.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\SalesReportController::template
 * @see app/Http/Controllers/Admin/SalesReportController.php:35
 * @route '/admin/reports/sales/template'
 */
    const templateForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: template.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\SalesReportController::template
 * @see app/Http/Controllers/Admin/SalesReportController.php:35
 * @route '/admin/reports/sales/template'
 */
        templateForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: template.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\SalesReportController::template
 * @see app/Http/Controllers/Admin/SalesReportController.php:35
 * @route '/admin/reports/sales/template'
 */
        templateForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: template.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    template.form = templateForm
const SalesReportController = { index, exportMethod, template, export: exportMethod }

export default SalesReportController