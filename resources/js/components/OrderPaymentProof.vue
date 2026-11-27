<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { approve, reject } from '@/routes/admin/orders/payment-proof';
import { store } from '@/routes/orders/payment-proof';

const props = defineProps<{
    orderNumber: string;
    status: string;
    provider: string | null;
    admin?: boolean;
    paymentProof: {
        uploaded_at: string | null;
        rejection_reason: string | null;
        download_url: string | null;
        can_upload: boolean;
    };
}>();
const upload = useForm<{ proof: File | null }>({ proof: null });
const rejection = useForm({ reason: '' });
const approval = useForm({});
function selectFile(event: Event): void {
    if (event.target instanceof HTMLInputElement) {
        upload.proof = event.target.files?.[0] ?? null;
    }
}
function submit(): void {
    upload.post(store.url(props.orderNumber), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => upload.reset(),
    });
}
function acceptProof(): void {
    if (
        confirm(
            'Pembayaran sudah masuk ke rekening dan nominalnya sesuai? Pesanan akan ditandai lunas.',
        )
    ) {
        approval.post(approve.url(props.orderNumber), { preserveScroll: true });
    }
}
function rejectProof(): void {
    rejection.post(reject.url(props.orderNumber), {
        preserveScroll: true,
        onSuccess: () => rejection.reset(),
    });
}
</script>

<template>
    <section
        v-if="provider === 'bank_transfer'"
        class="grid gap-4 rounded-lg border bg-card p-5"
        aria-labelledby="payment-proof-title"
    >
        <div>
            <h2 id="payment-proof-title" class="text-lg font-semibold">
                Bukti transfer
            </h2>
            <p class="mt-1 text-sm text-muted-foreground">
                Kirim bukti setelah transfer ke rekening yang tertera. Admin
                memeriksa dana sebelum menandai pesanan lunas.
            </p>
        </div>
        <Button
            v-if="paymentProof.download_url"
            as-child
            variant="outline"
            class="w-fit"
            ><a :href="paymentProof.download_url" target="_blank" rel="noopener"
                >Unduh bukti pembayaran</a
            ></Button
        >
        <p
            v-if="paymentProof.rejection_reason"
            class="rounded-md border border-destructive/30 p-3 text-sm"
            role="status"
        >
            Bukti perlu diperbaiki: {{ paymentProof.rejection_reason }}
        </p>
        <p
            v-else-if="paymentProof.uploaded_at && status === 'pending_payment'"
            class="text-sm"
            role="status"
        >
            Bukti terkirim dan menunggu pemeriksaan admin.
        </p>
        <p v-if="upload.recentlySuccessful" class="text-sm" role="status">
            Bukti pembayaran berhasil dikirim.
        </p>
        <form
            v-if="
                !admin &&
                paymentProof.can_upload &&
                (!paymentProof.uploaded_at || paymentProof.rejection_reason)
            "
            class="grid gap-3"
            @submit.prevent="submit"
        >
            <label for="payment-proof-file" class="grid gap-2 text-sm"
                >Foto atau PDF bukti transfer<Input
                    id="payment-proof-file"
                    type="file"
                    accept="image/jpeg,image/png,application/pdf"
                    required
                    @change="selectFile"
            /></label>
            <p class="text-xs text-muted-foreground">
                JPG, PNG, atau PDF. Maksimal 5 MB. Berkas hanya dapat dibuka
                oleh Anda dan admin.
            </p>
            <p
                v-if="upload.errors.proof"
                class="text-sm text-destructive"
                role="alert"
            >
                {{ upload.errors.proof }}
            </p>
            <progress
                v-if="upload.progress"
                :value="upload.progress.percentage"
                max="100"
                class="w-full"
                :aria-label="
                    'Unggahan ' + upload.progress.percentage + ' persen'
                "
            />
            <Button
                type="submit"
                :disabled="upload.processing || !upload.proof"
                class="w-fit"
                >{{
                    upload.processing ? 'Mengunggah…' : 'Kirim bukti transfer'
                }}</Button
            >
        </form>
        <template
            v-if="
                admin &&
                status === 'pending_payment' &&
                paymentProof.download_url
            "
        >
            <div
                v-if="Object.keys(approval.errors).length"
                class="text-sm text-destructive"
                role="alert"
            >
                <p v-for="error in approval.errors" :key="error">{{ error }}</p>
            </div>
            <Button
                v-if="!paymentProof.rejection_reason"
                type="button"
                class="w-fit"
                :disabled="approval.processing || rejection.processing"
                @click="acceptProof"
                >{{
                    approval.processing ? 'Memproses…' : 'Setujui pembayaran'
                }}</Button
            >
            <form
                class="grid gap-3 border-t pt-4"
                @submit.prevent="rejectProof"
            >
                <label class="grid gap-2 text-sm" for="payment-proof-reason"
                    >Alasan penolakan<textarea
                        id="payment-proof-reason"
                        v-model="rejection.reason"
                        required
                        minlength="10"
                        maxlength="1000"
                        rows="3"
                        class="w-full rounded-md border border-input bg-background p-3 focus-visible:ring-2 focus-visible:ring-ring"
                    />
                </label>
                <div
                    v-if="rejection.hasErrors"
                    class="text-sm text-destructive"
                    role="alert"
                >
                    <p v-for="error in rejection.errors" :key="error">
                        {{ error }}
                    </p>
                </div>
                <Button
                    type="submit"
                    variant="outline"
                    class="w-fit"
                    :disabled="approval.processing || rejection.processing"
                    >{{
                        rejection.processing
                            ? 'Menyimpan…'
                            : 'Tolak dan minta unggah ulang'
                    }}</Button
                >
            </form>
        </template>
    </section>
</template>
