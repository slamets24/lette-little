import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import biteship from './biteship'
/**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
export const rates = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rates.url(options),
    method: 'post',
})

rates.definition = {
    methods: ["post"],
    url: '/checkout/shipping-rates',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
rates.url = (options?: RouteQueryOptions) => {
    return rates.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
rates.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: rates.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
    const ratesForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: rates.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ShippingRateController::__invoke
 * @see app/Http/Controllers/ShippingRateController.php:12
 * @route '/checkout/shipping-rates'
 */
        ratesForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: rates.url(options),
            method: 'post',
        })
    
    rates.form = ratesForm
const shipping = {
    rates: Object.assign(rates, rates),
biteship: Object.assign(biteship, biteship),
}

export default shipping