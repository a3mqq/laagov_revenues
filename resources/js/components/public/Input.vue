<template>
    <div class="form-group">
        <label v-if="!withoutlabel" class="form-label text-primary" :for="name">{{ name_ar }}
            <span v-if="required" class="tx-danger">*</span></label>
        <span v-if="!inputType || inputType == 'input'">
            <div class="input-group mb-2">
                <div class="input-group-prepend">
                    <slot></slot>
                </div>
                <input class="form-control d-inline" :class="{ invalid: invalid }" :id="id ? id : name" :name="name"
                    :placeholder="type == 'date' ? placeholder : `أدخل ${name_ar} هنا`" :required="required"
                    :type="type ? type : 'text'" :value="value" :min="min" :dir="dir" :ref="reference"
                    :readonly="readonly == 'readonly'" :max="max" :maxlength="maxlength" :step="step" :list="list"
                    :pattern="pattern" :autofocus="autofocus" :disabled="disabled" v-on:keyup.enter="onKeyUpEnter"
                    @keyup="onKeyUp" @input="onInput" :multiple="multiple" />
                <div class="input-group-prepend mx-1">
                    <slot name="after"></slot>
                </div>
            </div>

        </span>
        <span v-if="inputType == 'textarea'">
            <textarea class="form-control" :class="{ invalid: invalid }" :id="id ? id : name" :name="name"
                :placeholder="type == 'date' ? placeholder : `أدخل ${name_ar} هنا`" :required="required"
                :type="type ? type : 'text'" :min="min" :dir="dir" :readonly="readonly == 'readonly'" :max="max"
                :maxlength="maxlength" :step="step" :pattern="pattern" :autofocus="autofocus"
                v-on:keyup.enter="onKeyUpEnter" @keyup="onKeyUp" @input="onInput" v-model="value"></textarea>
        </span>
        <small class="text-danger text-right" v-if="invalid && invalidMessage">{{ invalidMessage }}</small>
        <small class="text-primary text-right" v-if="info && !invalid">{{ info }}</small>

    </div>
</template>

<script>
    export default {
        props: [
            "name_ar",
            "readonly",
            "reference",
            "multiple",
            "withoutlabel",
            "name",
            "required",
            "dir",
            "type",
            "invalid",
            "invalidMessage",
            "info",
            "value",
            "step",
            "min",
            "max",
            "placeholder",
            "pattern",
            "autofocus",
            "list",
            "id",
            "maxlength",
            "inputType",
            "disabled",
        ],
        methods: {
            onKeyUp(event) {
                this.$emit("change", event);
            },
            onKeyUpEnter(event) {
                this.$emit("keyup", new KeyboardEvent("keyup", { keyCode: 13 }));
            },
            onInput(event) {
                this.$emit("input", event.target.value);
            },
        },
    };
</script>

<style></style>