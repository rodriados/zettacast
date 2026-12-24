# Zettacast user guide

Suppose you need to put today's date on a report. Reading the system clock is easy.
Testing how your report looks on the last day of the year is harder if you have
to wait until December 31.

You can give the report a clock through its constructor. That lets you choose a
system clock for your application and a clock with a fixed date for a test. Passing
a dependency to the object that needs it is called *dependency injection*.

Zettacast aims to generate the PHP that connects those objects when you build your
application.

> Zettacast is under development. Try the [runtime example](../README.md#try-it-locally)
> with a handwritten component. Dependency analysis is available.
> PHP generation is still under development.

## Getting started

[Create your first report](getting-started.md) with ordinary PHP, then see which
parts Zettacast would handle.

## Concepts

- [Bindings](concepts/bindings.md) explain how to choose an implementation for an
  interface.
- [Modules](concepts/modules.md) show where to keep those choices.
- [Components](concepts/components.md) show how to request a report and supply its
  title at runtime.
- [Dependency analysis](analysis.md) shows how to check the report component and
  trace a missing binding.
