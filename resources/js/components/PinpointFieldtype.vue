<template>
    <div class="pinpoint-fieldtype">
        <assets-fieldtype
            handle="image"
            :config="meta.assets.config"
            :meta="assetsMeta"
            :value="value.image ? [value.image] : []"
            :read-only="isReadOnly"
            @update:value="onImageChanged"
            @update:meta="assetsMeta = $event"
        />

        <template v-if="value.image_url">
            <Description class="mt-4 mb-2" :text="__('Click the image to add a pin. Drag a pin to move it.')" />

            <div ref="stage" class="pinpoint-stage">
                <img :src="value.image_url" draggable="false" alt="" />
                <div class="pinpoint-click-layer" :class="{ 'is-editable': !isReadOnly }" @click="addPoint" />
                <button
                    v-for="(point, index) in points"
                    :key="index"
                    type="button"
                    class="pinpoint-pin"
                    :class="{ 'is-editable': !isReadOnly }"
                    :style="{ left: point.x + '%', top: point.y + '%' }"
                    :aria-label="__('Pin') + ' ' + (index + 1)"
                    @mousedown="startDrag(index, $event)"
                    @click.stop
                    v-text="index + 1"
                />
            </div>

            <div v-if="points.length" class="pinpoint-points">
                <div
                    v-for="(point, index) in points"
                    :key="index"
                    class="pinpoint-point"
                >
                    <span class="pinpoint-number" v-text="index + 1" />
                    <div class="pinpoint-point-fields">
                        <Input
                            :model-value="point.heading"
                            :placeholder="__('Heading')"
                            :read-only="isReadOnly"
                            @update:model-value="updatePoint(index, { heading: $event })"
                        />
                        <Textarea
                            :model-value="point.text"
                            :placeholder="__('Text')"
                            :read-only="isReadOnly"
                            :rows="2"
                            @update:model-value="updatePoint(index, { text: $event })"
                        />
                    </div>
                    <Button
                        v-if="!isReadOnly"
                        icon="trash"
                        variant="ghost"
                        size="sm"
                        :aria-label="__('Remove')"
                        v-tooltip="__('Remove')"
                        @click="removePoint(index)"
                    />
                </div>
            </div>
        </template>
    </div>
</template>

<script>
import { FieldtypeMixin as Fieldtype } from '@statamic/cms';
import { Button, Description, Input, Textarea } from '@statamic/cms/ui';

export default {
    mixins: [Fieldtype],

    components: { Button, Description, Input, Textarea },

    data() {
        return {
            assetsMeta: this.meta.assets.meta,
            // Positions while a pin is dragged, so the value is only saved on release.
            dragPoints: null,
        };
    },

    computed: {
        points() {
            return this.dragPoints || this.value.points || [];
        },
    },

    methods: {
        save(changes) {
            this.update({ ...this.value, ...changes });
        },

        onImageChanged(ids) {
            const image = ids[0] || null;

            if (!image) {
                this.save({ image: null, image_url: null });
                return;
            }

            this.$axios.post(cp_url('assets-fieldtype'), { assets: [image] }).then((response) => {
                this.save({ image, image_url: response.data[0]?.url || null });
            });
        },

        // Position of a mouse event as a percentage of the image, rounded to two decimals.
        position(event) {
            const rect = this.$refs.stage.getBoundingClientRect();
            const clamp = (n) => Math.max(0, Math.min(100, Math.round(n * 100) / 100));

            return {
                x: clamp(((event.clientX - rect.left) / rect.width) * 100),
                y: clamp(((event.clientY - rect.top) / rect.height) * 100),
            };
        },

        addPoint(event) {
            if (this.isReadOnly) return;

            this.save({ points: [...this.points, { ...this.position(event), heading: null, text: null }] });
        },

        updatePoint(index, changes) {
            const points = [...this.points];
            points[index] = { ...points[index], ...changes };
            this.save({ points });
        },

        removePoint(index) {
            this.save({ points: this.points.filter((point, i) => i !== index) });
        },

        startDrag(index, event) {
            if (this.isReadOnly) return;

            event.preventDefault();
            this.dragPoints = [...this.points];

            const move = (e) => {
                this.dragPoints = this.dragPoints.map((point, i) => (i === index ? { ...point, ...this.position(e) } : point));
            };

            const release = () => {
                document.removeEventListener('mousemove', move);
                document.removeEventListener('mouseup', release);

                const points = this.dragPoints;
                this.dragPoints = null;
                this.save({ points });
            };

            document.addEventListener('mousemove', move);
            document.addEventListener('mouseup', release);
        },
    },
};
</script>

<style scoped>
.pinpoint-stage {
    position: relative;
    overflow: hidden;
    user-select: none;
    border: 1px solid var(--color-gray-200, #e5e7eb);
    border-radius: 0.5rem;
}
.pinpoint-stage img {
    display: block;
    width: 100%;
    height: auto;
}
.pinpoint-click-layer {
    position: absolute;
    inset: 0;
}
.pinpoint-click-layer.is-editable {
    cursor: crosshair;
}
.pinpoint-pin,
.pinpoint-number {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9999px;
    background: #2563eb;
    color: #fff;
    font-size: 0.875rem;
    font-weight: 700;
}
.pinpoint-pin {
    position: absolute;
    z-index: 1;
    width: 2rem;
    height: 2rem;
    translate: -50% -50%;
    box-shadow: 0 2px 6px rgb(0 0 0 / 0.35);
}
.pinpoint-pin.is-editable {
    cursor: move;
}
.pinpoint-points {
    display: grid;
    gap: 0.75rem;
    margin-top: 1rem;
}
.pinpoint-point {
    display: flex;
    gap: 0.75rem;
    padding: 0.75rem;
    border: 1px solid var(--color-gray-200, #e5e7eb);
    border-radius: 0.5rem;
}
.pinpoint-number {
    flex-shrink: 0;
    width: 1.75rem;
    height: 1.75rem;
}
.pinpoint-point-fields {
    display: grid;
    flex: 1;
    gap: 0.5rem;
}
</style>
