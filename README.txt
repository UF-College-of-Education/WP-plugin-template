# Welcome to the Plugin Template

If you've been writing WordPress plugins for a while, you're probably comfortable with the classic approach — a collection of functions, a handful of add_action() and add_filter() calls, and everything living more or less in one place. That style works great, and there's nothing wrong with it. But as plugins grow, it can get harder to keep things organized and avoid repeating yourself. This template introduces an object-oriented approach to solve that problem, and this guide will walk you through how it thinks.

## From Functions to Classes

In functional-style WordPress development, you might register a custom post type by writing a function and hooking it to init. In this template, that same work is handled by a class — a self-contained blueprint that bundles the registration logic together with the configuration it needs to do its job. Instead of writing a new function every time you need a new post type, you create a new instance of the post type class and pass it your settings. Same outcome, less repetition, easier to maintain.

Think of a class as a reusable form. You fill in the blanks — the post type name, its labels, its capabilities — and the class handles the rest. You don't need to rewrite the underlying logic each time.

## Everything Has a Home

One of the biggest shifts when moving to this architecture is that where code lives matters more deliberately. Rather than one long plugin file or a loosely organized collection of includes, this template gives each concern its own file and folder. Post type registration lives in one place, taxonomy registration in another, and so on. This makes it much easier to find what you're looking for and to hand the project off to someone else.

## The File Loader

To make all of those organized files actually load, the template includes a File Loader class. You can point it at a specific list of files you want to include, or simply point it at an entire folder and it will pull in every PHP file it finds there. This means you can add a new file to the right folder and it's automatically part of the plugin — no need to manually add an include or require statement every time.

_Example:_ 
``` 
    $base_url = plugin_dir_path( dirname( __FILE__ ) );
    $this->file_loader->register_directory($base_url . 'includes/post-types');
    $this->file_loader->register($base_url . 'includes/post-types.php'); // Already included bc its in the folder above this is just to demo how to register a single file.
    $this->file_loader->load();
```

## The Hook Loader

In a traditional plugin, your add_action() and add_filter() calls tend to be scattered throughout your files, firing immediately wherever they appear. This template takes a different approach with the Hook Loader class. Instead of registering hooks on the spot, every class in the plugin queues its actions and filters by calling add_action() or add_filter() on the Hook Loader. Those hooks are collected into a list but not registered with WordPress yet. Only when the main plugin class calls run() at the end of the setup process does the Hook Loader loop through the full list and register everything with WordPress at once.

This is a subtle but meaningful shift. It means all of your hook registrations happen in one predictable moment rather than at unpredictable points during file loading. It also makes the full list of hooks your plugin uses easy to reason about — they all flow through a single choke point rather than being sprinkled across a dozen files.

One thing to note: because the callback is defined on a class rather than as a standalone function, the Hook Loader registers it using the array( $component, $callback ) syntax that WordPress uses for object methods. From WordPress's perspective this works exactly the same as a function name — it's just pointing to a method on a specific object instance instead.

_Example:_ 
``` 
// The PLUGIN_NAME_Public includes an instance of a hook loader in a prop called hook_loader
$plugin_public = new PLUGIN_NAME_Public( $this->get_PLUGIN_NAME(), $this->get_version() );$this->hook_loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' ); 
```

## The Main Plugin Class

Tying everything together is the main plugin class, which acts as the entry point for the whole system. This is the equivalent of the top of your old plugin file where you used to set everything in motion. It instantiates the File Loader and Hook Loader, sets up your post types, registers all your hooks, and kicks everything off with a call to run(). If you're ever wondering where something starts, this is the place to look first.

The goal of this architecture isn't to make things more complicated — it's to make the plugin easier to extend later without having to untangle a web of functions. Once the pattern clicks, adding new features becomes a predictable, repeatable process rather than a judgment call each time.

## Using the Template

You will need to complete a couple of one time set up steps when you begin using this template in order to avoid naming conflicts and fatal errors.

1. Fork this repo into a new repo for your project.

2. Run a search for PLUGIN_NAME and replace with the handle you want to use for your plugin.

3. Run another search and replace for PLUGIN-NAME and replace with the handle you want to use in file names and folders. 

4. Update folder and file names. Replace the placeholder PLUGIN-NAME with the handle you chose in the previous step. 

If you encounter errors, it likely that there's either a mismatch between:

* A class name where it has been defined and where it is used (ie - where you invoke new ...) 

* A file path and the actual file or folder names

Once this is complete you are all set. Happy coding!