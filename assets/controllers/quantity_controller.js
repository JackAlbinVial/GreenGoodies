import { Controller } from "@hotwired/stimulus";

export default class extends Controller {
    static targets = ["input"];

    increment() {
        this.#change(1);
    }

    decrement() {
        this.#change(-1);
    }

    #change(step) {
        const input = this.inputTarget;
        const min = Number(input.min || 0);
        const max = Number(input.max || 99);
        const current = parseInt(input.value, 10) || 0;

        input.value = Math.min(max, Math.max(min, current + step));
    }
}
