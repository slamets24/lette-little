/**
 * Window event that opens the floating customer-support chat from anywhere
 * on a storefront page. Elements that fire it carry `data-opens-chat`, so
 * the chat does not treat that click as a click outside and close again.
 */
export const OPEN_SUPPORT_CHAT_EVENT = 'lette:open-chat';

export function openSupportChat(): void {
    window.dispatchEvent(new Event(OPEN_SUPPORT_CHAT_EVENT));
}
