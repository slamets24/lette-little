import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
const ShippingRateController = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ShippingRateController.url(options),
    method: 'post',
})

ShippingRateController.definition = {
    methods: ["post"],
    url: '/checkout/shipping-rates',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
ShippingRateController.url = (options?: RouteQueryOptions) => {
    return ShippingRateController.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
ShippingRateController.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: ShippingRateController.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
    const ShippingRateControllerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: ShippingRateController.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
        ShippingRateControllerForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: ShippingRateController.url(options),
            method: 'post',
        })
    
    ShippingRateController.form = ShippingRateControllerForm
export default ShippingRateController