import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
import salesF8b092 from './sales'
/**
* @see \App\Http\Controllers\Admin\SalesReportController::sales
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
export const sales = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sales.url(options),
    method: 'get',
})

sales.definition = {
    methods: ["get","head"],
    url: '/admin/reports/sales',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\SalesReportController::sales
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
sales.url = (options?: RouteQueryOptions) => {
    return sales.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\SalesReportController::sales
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
sales.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sales.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\SalesReportController::sales
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
sales.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sales.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\SalesReportController::sales
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
    const salesForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: sales.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\SalesReportController::sales
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
        salesForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sales.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\SalesReportController::sales
 * @see app/Http/Controllers/Admin/SalesReportController.php:16
 * @route '/admin/reports/sales'
 */
        salesForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sales.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    sales.form = salesForm
const reports = {
    sales: Object.assign(sales, salesF8b092),
}

export default reports