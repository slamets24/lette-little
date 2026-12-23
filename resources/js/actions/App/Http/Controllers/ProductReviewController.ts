import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ProductReviewController::store
 * @see app/Http/Controllers/ProductReviewController.php:12
 * @route '/reviews/{orderItem}'
 */
export const store = (args: { orderItem: number | { id: number } } | [orderItem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/reviews/{orderItem}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ProductReviewController::store
 * @see app/Http/Controllers/ProductReviewController.php:12
 * @route '/reviews/{orderItem}'
 */
store.url = (args: { orderItem: number | { id: number } } | [orderItem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { orderItem: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { orderItem: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    orderItem: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        orderItem: typeof args.orderItem === 'object'
                ? args.orderItem.id
                : args.orderItem,
                }

    return store.definition.url
            .replace('{orderItem}', parsedArgs.orderItem.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\ProductReviewController::store
 * @see app/Http/Controllers/ProductReviewController.php:12
 * @route '/reviews/{orderItem}'
 */
store.post = (args: { orderItem: number | { id: number } } | [orderItem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ProductReviewController::store
 * @see app/Http/Controllers/ProductReviewController.php:12
 * @route '/reviews/{orderItem}'
 */
    const storeForm = (args: { orderItem: number | { id: number } } | [orderItem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ProductReviewController::store
 * @see app/Http/Controllers/ProductReviewController.php:12
 * @route '/reviews/{orderItem}'
 */
        storeForm.post = (args: { orderItem: number | { id: number } } | [orderItem: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
const ProductReviewController = { store }

export default ProductReviewController