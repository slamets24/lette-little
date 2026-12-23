import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\BiteshipWebhookController::__invoke
 * @see app/Http/Controllers/BiteshipWebhookController.php:11
 * @route '/webhooks/biteship'
 */
export const webhook = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: webhook.url(options),
    method: 'post',
})

webhook.definition = {
    methods: ["post"],
    url: '/webhooks/biteship',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\BiteshipWebhookController::__invoke
 * @see app/Http/Controllers/BiteshipWebhookController.php:11
 * @route '/webhooks/biteship'
 */
webhook.url = (options?: RouteQueryOptions) => {
    return webhook.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\BiteshipWebhookController::__invoke
 * @see app/Http/Controllers/BiteshipWebhookController.php:11
 * @route '/webhooks/biteship'
 */
webhook.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: webhook.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\BiteshipWebhookController::__invoke
 * @see app/Http/Controllers/BiteshipWebhookController.php:11
 * @route '/webhooks/biteship'
 */
    const webhookForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: webhook.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\BiteshipWebhookController::__invoke
 * @see app/Http/Controllers/BiteshipWebhookController.php:11
 * @route '/webhooks/biteship'
 */
        webhookForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: webhook.url(options),
            method: 'post',
        })
    
    webhook.form = webhookForm
const biteship = {
    webhook: Object.assign(webhook, webhook),
}

export default biteship